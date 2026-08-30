<?php

namespace App\Http\Services\File;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FileService extends FileToolsService
{

    public function moveToPublic($file)
    {
        //set File
        $this->setFile($file);
        //execute provider
        $this->provider();
        //save File
        $result = $file->move(public_path($this->getFinalFileDirectory()), $this->getFinalFileName());
        return $result ? $this->getFileAddress() : false;
    }


  public function moveToStorage($file)
    {
        //set File
        $this->setFile($file);
        //execute provider
        $this->provider();
        //save File
        //livewire
         $result = Storage::putFileAs($this->getFinalFileDirectory() , $file , $this->getFileName().'.'.$this->getFileFormat());
        //normal
        // $result = $file->move(storage_path($this->getFinalFileDirectory()), $this->getFinalFileName());
        return $result ? $this->getFileAddress() : false;
    }
    
    
 public function saveBase64($base64Data, $fileName = null, $directory = null, $mimeType = 'image/jpeg')
{
  
    $base64_str = preg_replace('/^data:\w+\/\w+;base64,/', '', $base64Data);
    $binary = base64_decode($base64_str);
 
 
    $fileName = $fileName ?? time() . '.' . $extension;

    // مسیر دینامیک بر اساس تاریخ
    $year = date('Y');
    $month = date('m');
    $day = date('d');
    $finalDir = $directory ?? "studentProjects/project/$year/$month/$day";

    // ذخیره فایل
    $filePath = $finalDir . '/' . $fileName;
    
    $path = Str::replace('/storage' , '' , $filePath);
    
    Storage::put($path, $binary);

    return Storage::url($filePath); // یا getFileAddress() اگر سیستم خودت است
}


    public function deleteFile($filePath , $storage = false)
    {

        if($storage){
         // unlink(storage_path($filePath));
            Storage::delete($filePath);
          return true;
        }

        if(file_exists($filePath))
        {
            unlink($filePath);
            return true;
        }else{
            return false;
        }
    }


   /* public function deleteDirectoryAndFiles($directory)
    {
        if(!is_dir($directory))
        {
            return false;
        }

        $files = glob($directory . DIRECTORY_SEPARATOR . '*', GLOB_MARK);
        foreach($files as $file)
        {
            if(is_dir($file))
            {
                $this->deleteDirectoryAndFiles($file);
            }
            else{
                unlink($file);
            }
        }
        $result = rmdir($directory);
        return $result;
    }*/


}
