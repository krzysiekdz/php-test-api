<?php 

namespace App\Service;

use Riverline\MultiPartParser\Converters;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\KernelInterface;

class FileService {
    private $kernel;

    public function __construct(KernelInterface $kernel)
    {
        $this->kernel = $kernel;
    }

    public function getRootDir() {
        return $this->kernel->getProjectDir();
    }

    public function writeTextToFile($filename, $text) {
        $path = $this->getRootDir() . "/data_files/$filename";
        $file = fopen($path, 'w');
        if($file) {
            fwrite($file, $text);
            fclose($file);
        }
    }

    function moveUploadedFile($f, $jednostka_id, $module, $id_record, $fname = null): bool {
        $dest = $this->getRootDir() . "/data_files/assets/$jednostka_id";
        if(!is_dir($dest)) {
            if(!mkdir($dest)) { return false; }
        }
        $dest .= "/$module";
        if(!is_dir($dest)) {
            if(!mkdir($dest)) { return false; }
        }
        $dest .= "/$id_record";
        if(!is_dir($dest)) {
            if(!mkdir($dest)) { return false; }
        }
        $dest_name =  $fname ?? $f['name']; 
        // $this->writeTextToFile('file.txt', json_encode(['a' => "$dest\\$dest_name", 'b' => $f['tmp_name']]));
        // return move_uploaded_file($f['tmp_name'], "$dest\\$dest_name" );
        return $this->copyAndRemove($f['tmp_name'], "$dest/$dest_name" );
    }

    function copyAndRemove($src, $dst): bool {
        if(!file_exists($src)) return false;
        if(copy($src, $dst)) {
            unlink($src);
            return true;
        }
        return false;
    }

    function copyAttachFile($jednostka_id, $module, $id_record_src, $fname, $id_record_dst): bool {
        $dest = $this->getRootDir() . "/data_files/assets/$jednostka_id";
        if(!is_dir($dest)) {
            if(!mkdir($dest)) { return false; }
        }
        $dest .= "/$module";
        if(!is_dir($dest)) {
            if(!mkdir($dest)) { return false; }
        }
        $src = $dest."/$id_record_src/$fname";
        $dest .= "/$id_record_dst";
        if(!is_dir($dest)) {
            if(!mkdir($dest)) { return false; }
        }
        return $this->copyFile($src, "$dest/$fname" );
    }

    function copyFile($src, $dst): bool {
        if(!file_exists($src)) return false;
        if(copy($src, $dst)) {
            return true;
        }
        return false;
    }
    
    function removeUploadedFile($name, $jednostka_id, $module, $id_record): bool {
        $path = $this->getRootDir() . "/data_files/assets/$jednostka_id/$module/$id_record/$name";
        if(file_exists($path)) {
            return unlink($path);
        }
        return true;
    }

    function removeFolderData($jednostka_id, $module, $id_record): bool {
        $path = $this->getRootDir() . "/data_files/assets/$jednostka_id/$module/$id_record";
        return $this->removeDirectory($path);
    }

    function removeDirectory($dir) {
        if (!is_dir($dir)) {
            return false;
        }

        $files = scandir($dir);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $filePath = $dir . '/' . $file;
            if (is_dir($filePath)) {
                $this->removeDirectory($filePath); // Recursively delete subdirectories
            } else {
                unlink($filePath); // Delete files
            }
    }

    return rmdir($dir); // Finally, remove the empty directory
}

    function getThumbName($fname) {
        $thumbName = $this->getFileName($fname) .'_thumb.'. $this->getFileExt($fname);
        return $thumbName;
    }
    
    function getFileExt($path): string {
        return pathinfo($path, PATHINFO_EXTENSION);
    }
    
    function getFilename($path): string {
        $info = pathinfo($path);
        return $info['filename'];
    }

    public function getUploadedFile($fkey, Request $request)
    {
        if($request->getMethod() == 'POST') {
            return $request->files->get($fkey);
        }
        if ($request->getMethod() == 'PUT') {
            $document = Converters\HttpFoundation::convert($request);
            if (!$document->isMultiPart()) {
                return null;
            }

            $filePartArray = $document->getPartsByName($fkey);
            $filePart = current($filePartArray);
            if (!$filePart || !$filePart->isFile()) {
                return null;
            }
            $filePath = tempnam(sys_get_temp_dir(), 'temp_file_');
            file_put_contents($filePath, $filePart->getBody());
            $uploadedFile = [
                'tmp_name' => $filePath, 
                'name' =>  $filePart->getFileName(), 
                'type' => $filePart->getMimeType(),
                'error' => 0,
                'size' => filesize($filePath),
            ];
            return $uploadedFile;
        }

        return null;
    }
}