<?php
namespace App\Core;

/**
 * Small utility helpers used by views and controllers.
 */
class Utility
{
    /**
     * Build a URL to an image in public/assets/images.
     * If HTTP host is available, returns an absolute URL (scheme://host/path),
     * otherwise returns a path relative to the front controller (e.g. /assets/images/name.jpg).
     *
     * @param string $name Image file name (e.g. "foo.png" or "dir/foo.png").
     * @return string
     */
    public static function imageUrl(string $name): string
    {
        $name = ltrim($name, '/');
        // Allow overriding the base assets path via environment variable ASSET_BASE.
        // Example: set ASSET_BASE=/mvc/public to produce /mvc/public/assets/images/NAME
        $assetBase = getenv('ASSET_BASE') ?: null;

        // Try to detect where the image actually lives on the server filesystem.
        // First prefer DOCUMENT_ROOT-based locations (common on hosted services).
        $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/');
        $candidates = [];
        if ($docRoot !== '') {
            $candidates[] = [$docRoot . '/assets/images/' . $name, '/assets/images/' . $name];
            $candidates[] = [$docRoot . '/public/assets/images/' . $name, '/public/assets/images/' . $name];
        }
        // also include the project-local public folder (when document root points elsewhere)
        $localPath = __DIR__ . '/../../public/assets/images/' . $name;
        $candidates[] = [$localPath, '/public/assets/images/' . $name];

        foreach ($candidates as [$fsPath, $urlPath]) {
            if ($fsPath && file_exists($fsPath)) {
                // found the file on disk; return absolute URL if host known
                if (!empty($_SERVER['HTTP_HOST'])) {
                    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                    return $https . '://' . $_SERVER['HTTP_HOST'] . $urlPath;
                }
                return $urlPath;
            }
        }

        // If the file does not exist on disk, return a safe placeholder image
        if (!empty($name)) {
            return 'https://via.placeholder.com/600x400?text=' . urlencode($name);
        }

        if ($assetBase) {
            // normalize
            $assetBase = rtrim($assetBase, '/');
            // if assetBase looks like a URL with scheme, build absolute URL
            if (preg_match('#^https?://#', $assetBase)) {
                return $assetBase . '/assets/images/' . $name;
            }
            // otherwise return as a path relative to webroot
            return $assetBase . '/assets/images/' . $name;
        }

        // Default behavior: build path relative to front controller
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $base = rtrim(dirname($script), '/\\');
        if ($base === '/' || $base === '\\' || $base === '') {
            $base = '';
        }

        $path = $base . '/assets/images/' . $name;

        // If server host info present, return absolute URL
        if (!empty($_SERVER['HTTP_HOST'])) {
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            return $https . '://' . $host . $path;
        }

        return $path;
    }

    /**
     * Handle uploaded image from a file input and store it in public/assets/images.
     * Returns the stored filename on success, or null on failure/no upload.
     *
     * @param array $fileEntry One entry from $_FILES (e.g. $_FILES['image'])
     * @return string|null
     */
    public static function uploadImage(array $fileEntry): ?string
    {
        if (empty($fileEntry) || empty($fileEntry['tmp_name']) || $fileEntry['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = $fileEntry['tmp_name'];
        $orig = $fileEntry['name'];
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $ext = $ext ? strtolower($ext) : '';

        $allowed = ['jpg','jpeg','png','gif','webp'];
        if ($ext && !in_array($ext, $allowed, true)) {
            return null;
        }

        // ensure public/assets/images exists
        $publicDir = __DIR__ . '/../../public/assets/images';
        if (!is_dir($publicDir)) {
            mkdir($publicDir, 0755, true);
        }

        // generate unique name
        $basename = bin2hex(random_bytes(8));
        $filename = $basename . ($ext ? ('.' . $ext) : '');
        $dest = $publicDir . '/' . $filename;

        if (!move_uploaded_file($tmp, $dest)) {
            return null;
        }

        return $filename;
    }
}