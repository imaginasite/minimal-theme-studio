<?php
/** Build the installable plugin ZIP from the current source tree. */

if ( 'cli' !== PHP_SAPI ) {
    exit;
}

$root = dirname( __DIR__ );
$slug = 'minimal-theme-studio';
$output = $root . '/dist';
$archive = '';

try {
    if ( ! class_exists( 'ZipArchive' ) ) {
        throw new RuntimeException( 'Enable the PHP zip extension to build the release.' );
    }
    $main_file = $slug . '.php';
    if ( ! preg_match( '/^\s*\*\s*Version:\s*(\d+\.\d+\.\d+)\s*$/m', file_get_contents( $root . '/' . $main_file ), $version ) ) {
        throw new RuntimeException( 'Unable to read the plugin version.' );
    }

    $files = array( $main_file, 'readme.txt', 'LICENSE' );
    foreach ( array( 'assets', 'includes', 'languages' ) as $directory ) {
        $items = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root . '/' . $directory, FilesystemIterator::SKIP_DOTS ) );
        foreach ( $items as $item ) {
            if ( $item->isLink() || ! $item->isFile() ) {
                throw new RuntimeException( 'Unexpected release entry: ' . $item->getPathname() );
            }
            $files[] = substr( $item->getPathname(), strlen( $root ) + 1 );
        }
    }
    sort( $files );

    if ( ! is_dir( $output ) && ! mkdir( $output ) && ! is_dir( $output ) ) {
        throw new RuntimeException( 'Unable to create the dist directory.' );
    }
    $archive = tempnam( $output, $slug . '-' );
    $zip = new ZipArchive();
    if ( false === $archive || true !== $zip->open( $archive, ZipArchive::OVERWRITE ) ) {
        throw new RuntimeException( 'Unable to create the release archive.' );
    }
    foreach ( $files as $file ) {
        if ( ! $zip->addFile( $root . '/' . $file, $slug . '/' . str_replace( DIRECTORY_SEPARATOR, '/', $file ) ) ) {
            throw new RuntimeException( 'Unable to add to the ZIP: ' . $file );
        }
    }
    $destination = $output . '/' . $slug . '-' . $version[1] . '.zip';
    if ( ! $zip->close() || ! rename( $archive, $destination ) ) {
        throw new RuntimeException( 'Unable to finish the release archive.' );
    }
    echo $destination . PHP_EOL;
} catch ( Throwable $error ) {
    if ( $archive && is_file( $archive ) ) {
        unlink( $archive );
    }
    fwrite( STDERR, $error->getMessage() . PHP_EOL );
    exit( 1 );
}
