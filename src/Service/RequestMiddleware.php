<?php 

namespace App\Service;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Riverline\MultiPartParser\Converters;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class RequestMiddleware {

    //w przypadku metody PUT gdy request jest multipart => chcemy wstzyknac te dane - analogicznie jak jest w $_FILES oraz $_POST
    public function onKernelRequest(RequestEvent $event) {
        $r = $event->getRequest();
        if($r->getMethod() == 'PUT') {
            $document = Converters\HttpFoundation::convert($r);
            if (!$document->isMultiPart()) {
                return; //jesli dokument nie jest multipart - nic nie musimy robic 
            }

            $parts = $document->getParts();
            foreach($parts as $p) {
                if($p->isFile()) {
                    $filePath = tempnam(sys_get_temp_dir(), 'temp_file_');
                    file_put_contents($filePath, $p->getBody());
                    $uploadedFile = [
                        'tmp_name' => $filePath, 
                        'name' =>  $p->getFileName(), 
                        'type' => $p->getMimeType(),
                        'error' => 0,
                        'size' => filesize($filePath),
                    ];
                    $_FILES[$p->getName()] = $uploadedFile;
                    // $r->files->set($p->getName(), 
                    //     new UploadedFile($filePath, $p->getFileName(), $p->getMimeType(), 0, true));
                }
                else {
                    $r->request->set($p->getName(), $p->getBody());
                }
            }
        }
    }
}