<?php

class Image extends MysqliConnect {
    private $image;
    
    private function setImageInfo($image, $table){
        $this->name = $image['name'];
        $this->temp = $image['tmp_name'];
        $this->size = $image['size'];
        $this->error = $image['error'];
        $this->table = $table;
    }
    
    private function checkImage(){
        /* get file extension and rename file */
        $imageExe = explode('.', $this->name);
        $imageExe = strtolower(end($imageExe));
        $newName = uniqid($this->table, FALSE).'.'.$imageExe;
        /* array of allowed extensions */
        $allowed = ["bmp","jpeg","jpg","png","gif","svg"];
        /* check extension and size and error */
        if(!in_array($imageExe, $allowed)){
            $resault['msg'] = 'ce type de fichier n\'est pas autorisé';
            $resault['status'] = 0;
        }else if($this->size > 1024 * 1024){
            $resault['msg'] = 'la taille de cette image est trop grande';
            $resault['status'] = 0;
        }else if($this->error != 0){
            $resault['msg'] = 'une error pandant le chargement de l\'image';
            $resault['status'] = 0;
        }else{
            $resault['status'] = 1;
            $resault['name'] = $newName;
        }
        return $resault;
    }
    
    public function addImage($image, $table){
        /* set image info */
        $this->setImageInfo($image, $table);
        /* check if file is clean */
        $result = $this->checkImage();
        if($result['status'] == 1){
            /* set directory */
            $dir = __DIR__.'/../uplaod/'.$this->table.'/';
            $imageDire = $dir.$result['name'];
            /* check if directory exist and creat it if not */
            if(!file_exists($dir)){
                mkdir($dir , 0777 , TRUE);
            }
            /* move uploaded file */
            if(move_uploaded_file($this->temp, $imageDire)){
                $result['name'] = $result['name'];
                $result['status'] = 1;
            }else{
                $result['msg'] = 'une error pandant le chargement de l\'image';
                $result['status'] = 0;
            }
        }
        return $result;
    }
}