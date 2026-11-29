/** Disposable WordPress only. With MTS_QA_POST, check the active exported theme with Studio disabled. */
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function studio(page, url) {
    const location = new URL('wp-admin/themes.php?page=minimal-theme-studio', url);
    await page.goto(location.href);
    const record = await page.evaluate(() => wp.apiFetch({
        path: '/minimal-theme-studio/v1/projects',
        method: 'POST',
        data: { operation: 'create', name: 'Group style browser test' },
        headers: { 'X-WP-Nonce': MTS_CONFIG.restNonce }
    }));
    location.searchParams.set('project', record.id);
    await page.goto(location.href);
    await page.getByRole('radio', { name: 'Components', exact: true }).click();
    const panel = page.locator('#mts-panel-element');
    const frame = page.frameLocator('.mts-frame');
    const board = page.locator('#mts-preview-stage');
    const part = panel.getByLabel('Part to edit');
    const style = panel.getByRole('combobox', {name: 'Style', exact: true});
    const add = async name => {
        await page.getByRole('button', { name: /Add to the (top|bottom) of the grid/ }).last().click();
        await page.getByRole('menuitem', { name, exact: true }).click();
        await frame.locator('[data-mts-component-type="' + name.toLowerCase() + '"]').waitFor();
        assert.equal(await part.inputValue(), 'container');
    };
    const create = async name => {
        await panel.getByRole('button', { name: '+ Add a style' }).click();
        const dialog = page.getByRole('dialog');
        await dialog.getByLabel('Style name').fill(name);
        await dialog.getByRole('button', { name: 'Create style' }).click();
        await panel.getByRole('button', { name: 'Delete this style' }).waitFor();
        return style.inputValue();
    };

    await add('Section');
    const section = frame.locator('[data-mts-component-type="section"]').last();
    assert.equal(await section.locator('h2, p, a:not(.wp-element-button), .wp-element-button').count(), 4);
    const sectionSlug = await create('Featured section');
    await part.selectOption('headings');
    const size = panel.getByLabel('Reference size (px)', { exact: true });
    assert.equal(await size.inputValue(), '');
    await size.fill('37');
    await size.blur();
    await frame.locator('.is-style-mts-section-' + sectionSlug + ' h2').waitFor();
    const quick = panel.getByLabel('Edit with a command');
    const command = page.waitForResponse(r => decodeURIComponent(r.url()).includes('/minimal-theme-studio/v1/command'));
    await quick.fill('container gap 3u');
    await quick.press('Enter');
    const commandResponse = await command;
    assert(commandResponse.ok() && commandResponse.request().postDataJSON().edits, 'Group shorthand uses the scoped command without a provider');
    await add('Card');
    const card = frame.locator('[data-mts-component-type="card"]').last();
    assert.equal(await card.locator('img').count(), 1);
    await card.locator('img').evaluate(img => img.decode());
    const cardSlug = await create('Compact card');
    const examples = frame.locator('.mts-workshop-preview [data-mts-component]');
    assert.equal(await examples.last().getAttribute('data-mts-component-type'), 'card');
    assert(await board.evaluate(el => el.scrollTop > 0), 'Studio scrolled to the appended example');
    await page.getByRole('button', { name: 'Undo', exact: true }).click();
    await panel.getByRole('button', { name: 'Delete this style' }).waitFor({ state: 'hidden' });
    await page.getByRole('button', { name: 'Redo', exact: true }).click();
    await card.locator('.is-style-mts-card-' + cardSlug + ' h2').click();
    await panel.getByRole('button', { name: 'Delete this style' }).waitFor();
    await panel.getByRole('button', { name: 'Delete this style' }).click();
    assert.equal(await style.inputValue(), '');
    assert.equal(await frame.locator('[data-mts-component-type="card"]').count(), 2);
    const sectionControls = frame.locator('.mts-preview-component').filter({ has: frame.locator('.is-style-mts-section-' + sectionSlug) });
    await sectionControls.getByRole('button', { name: 'Remove this example from the grid' }).click();
    await frame.locator('.is-style-mts-section-' + sectionSlug).waitFor({ state: 'detached' });
    const response = page.waitForResponse(r => r.request().method() === 'POST' && /\/minimal-theme-studio\/v1\/project(?:$|[&#?])/.test(decodeURIComponent(r.url())));
    await page.getByRole('button', { name: 'Save', exact: true }).click();
    assert((await response).ok(), 'Save passes the server validator');
    const saved = await page.evaluate(id => wp.apiFetch({
        path: '/minimal-theme-studio/v1/projects',
        method: 'POST',
        data: { operation: 'open', id },
        headers: { 'X-WP-Nonce': MTS_CONFIG.restNonce }
    }), record.id);
    assert(saved.project.design.extraStyles.section.some(v => v.slug === sectionSlug));
    assert(!saved.project.design.extraStyles.card.length);
    assert.equal(saved.project.design.styles['section-headings--' + sectionSlug].normal.size, 37 / 16);
    assert.equal(saved.project.design.styles['section--' + sectionSlug].normal.gap, 3);
    assert(!saved.project.design.canvas.some(item => item.type === 'section' && item.style === sectionSlug));
    console.log('PASS Studio menu, manual part controls, inherited values, example order and scrolling, undo/redo, deletion and save');
}

async function gutenberg(page, url, id) {
    await page.goto(new URL('wp-admin/post.php?post=' + id + '&action=edit', url).href);
    await page.waitForFunction(() => window.wp?.data?.select('core/editor')?.getCurrentPostId() && wp.data.select('core/blocks')?.getBlockStyles('core/group')?.some(s => s.name === 'mts-card-featured'));
    const result = await page.evaluate(() => {
        const editor = wp.data.select('core/block-editor');
        const roots = editor.getBlocks();
        const all = blocks => blocks.flatMap(block => [block, ...all(block.innerBlocks)]);
        const groups = wp.data.select('core/blocks').getBlockStyles('core/group');
        const invalid = all(roots).filter(block => !block.isValid).map(block => ({
            name: block.name, saved: block.originalContent, expected: wp.blocks.getSaveContent(block.name, block.attributes, block.innerBlocks)
        }));
        return { invalid, groups, outerId: roots[0].clientId };
    });
    assert.deepEqual(result.invalid, [], 'Gutenberg validation details: ' + JSON.stringify(result.invalid));
    for (const name of ['mts-section-featured','mts-card-featured','mts-card-empty']) {
        assert(result.groups.some(style => style.name === name), name + ' is available on Group');
    }
    await page.evaluate(id => wp.data.dispatch('core/block-editor').selectBlock(id), result.outerId);
    const editor = page.frameLocator('iframe[name="editor-canvas"]');
    const styles = async (area, mode) => {
        const rule = async (selector, property) => area.locator(selector).first().evaluate((el, property) => getComputedStyle(el)[property], property);
        assert.equal(await rule('.is-style-mts-section-featured', 'backgroundColor'), 'rgb(29, 35, 39)', mode + ' section background');
        assert.equal(await rule('.is-style-mts-section-featured', 'paddingTop'), '32px', mode + ' section spacing preset');
        assert.equal(await rule('.is-style-mts-section-featured h2', 'color'), 'rgb(238, 221, 153)', mode + ' section title');
        assert.equal(await rule('.is-style-mts-section-featured a:not(.wp-element-button)', 'color'), 'rgb(238, 204, 170)', mode + ' section link');
        assert.equal(await rule('.is-style-mts-card-featured', 'backgroundColor'), 'rgb(240, 240, 241)', mode + ' nested card background');
        assert.equal(await rule('.is-style-mts-card-featured', 'borderTopLeftRadius'), '8px', mode + ' card radius');
        assert.equal(await rule('.is-style-mts-card-featured', 'borderTopWidth'), '1px', mode + ' card border');
        assert.notEqual(await rule('.is-style-mts-card-featured', 'boxShadow'), 'none', mode + ' card shadow preset');
        assert.equal(await rule('.is-style-mts-card-featured h2', 'color'), 'rgb(52, 86, 120)', mode + ' nested card title');
        assert.equal(await rule('.is-style-mts-card-featured .wp-element-button', 'backgroundColor'), 'rgb(103, 84, 131)', mode + ' nested card button');
        const paragraphs = area.locator('.is-style-mts-card-featured p');
        assert.equal(await paragraphs.last().evaluate(el => getComputedStyle(el).color), 'rgb(152, 69, 44)', mode + ' explicit local block color wins');
        assert.equal(await paragraphs.first().evaluate(el => getComputedStyle(el).color), 'rgb(29, 35, 39)', mode + ' card copy follows the card foreground');
        assert.equal(await rule('.is-style-mts-card-empty p', 'color'), 'rgb(255, 255, 255)', mode + ' empty card inherits the section foreground');
        assert.equal(await rule('.wp-block-group:has(> p:text-is("Unstyled group"))', 'backgroundColor'), 'rgba(0, 0, 0, 0)', mode + ' ordinary Group remains transparent');
        assert.equal(await rule('.wp-block-group:has(> p:text-is("Unstyled group"))', 'paddingTop'), '0px', mode + ' ordinary Group has no authored inset');
    };
    await styles(editor, 'Gutenberg');
    const save = await page.evaluate(async id => {
        const { getBlocks } = wp.data.select('core/block-editor');
        const content = wp.blocks.serialize(getBlocks());
        return wp.apiFetch({ path: '/wp/v2/pages/' + id, method: 'POST', data: { content } });
    }, id);
    assert.equal(String(save.id), id, 'Gutenberg markup saves through WordPress');
    await page.reload();
    await page.waitForFunction(() => wp?.data?.select('core/block-editor')?.getBlocks().length > 0);
    assert(await page.evaluate(() => {
        const valid = blocks => blocks.every(block => block.isValid && valid(block.innerBlocks));
        return valid(wp.data.select('core/block-editor').getBlocks());
    }), 'Saved blocks remain valid when reopened');
    await page.goto(new URL('?page_id=' + id, url).href);
    await styles(page, 'Standalone front end');
    console.log('PASS native Group styles, nested cascade, local override, neutral Groups, save/reopen and standalone front end');
}

(async () => {
    const url = process.env.MTS_QA_URL;
    const id = process.env.MTS_QA_POST;
    assert(url && process.env.MTS_QA_USER && process.env.MTS_QA_PASSWORD, 'Set disposable MTS_QA credentials');
    const browser = await chromium.launch({ headless: true });
    try {
        const page = await browser.newPage({viewport:{width:1440,height:1040}});
        page.setDefaultTimeout(15000);
        await page.route('**/*', route => new URL(route.request().url()).origin === new URL(url).origin ? route.continue() : route.abort());
        await page.goto(new URL('wp-login.php', url).href);
        await page.locator('#user_login').fill(process.env.MTS_QA_USER);
        await page.locator('#user_pass').fill(process.env.MTS_QA_PASSWORD);
        await Promise.all([page.waitForURL('**/wp-admin/**'), page.locator('#wp-submit').click()]);
        if (id) await gutenberg(page, url, id);
        else await studio(page, url);
    } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
