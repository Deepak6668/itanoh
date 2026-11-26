<?php

namespace App\Controllers;
use App\Controllers\BaseController;

use App\Services\VimeoService;


class homeSet extends BaseController
{
    protected $vimeoService;

    public function __construct()
    {
        $this->vimeoService = new VimeoService();
         $this->session = \Config\Services::session();

        $session = $this->session->start();
                $session = session();

        
        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }
    }



    public function video_upload()
    {
        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

          
          return redirect('admin');

        }
        return view('admin/upload-video');
        
    }
    public function upload_video()
    {
        die('1');
        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }
        
        helper(['form', 'filesystem']);

        $uploadDir = WRITEPATH . 'uploads/videos/';
        $chunk = $this->request->getPost('chunk');
        $chunks = $this->request->getPost('chunks');
        $fileName = $this->request->getPost('name');

        // Create the upload directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Handle file chunk
        if (isset($_FILES['file']['tmp_name'])) {
            $tempFilePath = $uploadDir . $fileName . '.part' . $chunk;
            move_uploaded_file($_FILES['file']['tmp_name'], $tempFilePath);



            // If this is the last chunk, combine all parts
            if ($chunk == $chunks - 1) {
                $targetFilePath = $uploadDir . $fileName;
                $output = fopen($targetFilePath, 'wb');

                for ($i = 0; $i < $chunks; $i++) {
                    $partFilePath = $uploadDir . $fileName . '.part' . $i;
                    fwrite($output, file_get_contents($partFilePath));
                    unlink($partFilePath); // Delete the part file
                }

                fclose($output);

            $filePath = WRITEPATH . 'uploads/videos/'.$fileName;
            $vimeoLink = $this->vimeoService->uploadVideo($filePath);


                return $this->response->setJSON(['status' => 'completed']);
            }

            return $this->response->setJSON(['status' => 'partial']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'No file uploaded']);
    }

    
}
