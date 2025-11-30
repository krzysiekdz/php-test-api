<?php 

namespace App\Service;

class ImageService {

    function resizeImage($imgObject, $savePath, $imgName, $imgMaxWidth, $imgMaxHeight, $imgQuality) {
        if(!file_exists($imgObject)) return null;
        list($imgWidth, $imgHeight) = getimagesize($imgObject);
        $imgAspectRatio = $imgWidth / $imgHeight;
        if ($imgMaxWidth / $imgMaxHeight > $imgAspectRatio) {
            $imgMaxWidth = $imgMaxHeight * $imgAspectRatio;
        }
        else {
            $imgMaxHeight = $imgMaxWidth / $imgAspectRatio;
        }
        $src_img = imagecreatefromjpeg($imgObject); //imagecreatefrompng, imagecreatefromgif
        $dst_img = imagecreatetruecolor($imgMaxWidth, $imgMaxHeight);
        imagecopyresampled($dst_img, $src_img, 0, 0, 0, 0, $imgMaxWidth, $imgMaxHeight, $imgWidth, $imgHeight);
        $dst_path = $savePath . $imgName;
        imagejpeg($dst_img, $dst_path , $imgQuality);
        unset($src_img);
        unset($dst_img);
        
        return $dst_path;
    }

    function isImage(string $fname) {
        return in_array($this->getExt($fname), ['jpg', 'jpeg', 'png', 'gif']);
    }

    function getExt(string $fname) {
        $ext = pathinfo($fname, PATHINFO_EXTENSION);
        return strtolower($ext);
    }

    function getFileName(string $fname) {
        $name = pathinfo($fname, PATHINFO_FILENAME);
        return strtolower($name);
    }
}