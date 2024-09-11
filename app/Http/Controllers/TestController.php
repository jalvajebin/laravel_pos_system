<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    public function downloadDb()
    {
        // // Set the database information
        // $host = env('DB_HOST');
        // $port = env('DB_PORT');
        // $database = env('DB_DATABASE');
        // $username = env('DB_USERNAME');
        // $password = env('DB_PASSWORD');

        // // Create a temporary directory to store the dump and files
        // $tempDir = tempnam(sys_get_temp_dir(), 'db_dump_');
        // unlink($tempDir);
        // mkdir($tempDir);

        // // Use mysqldump command to create a dump of the database
        // exec("mysqldump --host=$host --port=$port --user=$username --password=$password $database > $tempDir/database_dump.sql");

        // // Copy the storage files to the temporary directory
        // $files = Storage::allFiles();
        // foreach ($files as $file) {
        //     $fileName = basename($file);
        //     Storage::copy($file, $tempDir . '/' . $fileName);
        // }

        // // Zip the temporary directory
        // $zipFileName = 'backup_' . date('Y-m-d_H-i-s') . '.zip';
        // $zipFilePath = sys_get_temp_dir() . '/' . $zipFileName;
        // exec("zip -r $zipFilePath $tempDir");

        // // Delete the temporary directory
        // exec("rm -rf $tempDir");

        // // Return the download response
        // return response()->download($zipFilePath)->deleteFileAfterSend(true);



        //api

        // // Set the database information
        // $host = env('DB_HOST');
        // $port = env('DB_PORT');
        // $database = env('DB_DATABASE');
        // $username = env('DB_USERNAME');
        // $password = env('DB_PASSWORD');

        // // Create a temporary directory to store the dump and files
        // $tempDir = tempnam(sys_get_temp_dir(), 'db_dump_');
        // unlink($tempDir);
        // mkdir($tempDir);

        // // Use mysqldump command to create a dump of the database
        // exec("mysqldump --host=$host --port=$port --user=$username --password=$password $database > $tempDir/database_dump.sql");

        // // Copy the storage files to the temporary directory
        // $files = Storage::allFiles();
        // foreach ($files as $file) {
        //     $fileName = basename($file);
        //     Storage::copy($file, $tempDir . '/' . $fileName);
        // }

        // // Zip the temporary directory
        // $zipFileName = 'backup_' . date('Y-m-d_H-i-s') . '.zip';
        // $zipFilePath = public_path($zipFileName);
        // $zipCommand = "zip -r $zipFilePath $tempDir";

        // // Execute the zip command
        // $zipOutput = [];
        // $zipReturnCode = 0;
        // exec($zipCommand . ' && echo "Zip completed"', $zipOutput, $zipReturnCode);

        // // Check if zip command executed successfully
        // if ($zipReturnCode !== 0) {
        //     // Log error or handle accordingly
        //     Log::error("Failed to zip files: " . implode("\n", $zipOutput));
        //     return response()->json(['error' => 'Failed to create backup'], 500);
        // }

        // // Delete the temporary directory
        // exec("rm -rf $tempDir");

        // // Get the URL for the generated zip file
        // $downloadUrl = url($zipFileName);

        // // Return the download URL in the API response
        // $response = response()->json(['download_url' => $downloadUrl]);

        // // Delete the backup file from the public directory
        // Storage::delete($zipFileName);

        // return $response;



        return  $this->dbDownload();
    }

    public function dbDownload()
    {
        // Set the database information
        $host = env('DB_HOST');
        $port = env('DB_PORT');
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        // Create a temporary directory to store the dump and files
        $tempDir = tempnam(sys_get_temp_dir(), 'db_dump_');
        unlink($tempDir);
        mkdir($tempDir);

        // Use mysqldump command to create a dump of the database
        exec("mysqldump --host=$host --port=$port --user=$username --password=$password $database > $tempDir/database_dump.sql");

        // Copy the storage files to the temporary directory
        $files = Storage::allFiles();
        foreach ($files as $file) {
            $fileName = basename($file);
            Storage::copy($file, $tempDir . '/' . $fileName);
        }

        // Zip the temporary directory
        $zipFileName = 'backup_' . date('Y-m-d_H-i-s') . '.zip';
        $zipFilePath = public_path($zipFileName);
        $zipCommand = "zip -r $zipFilePath $tempDir";

        // Execute the zip command
        $zipOutput = [];
        $zipReturnCode = 0;
        exec($zipCommand . ' && echo "Zip completed"', $zipOutput, $zipReturnCode);

        // Check if zip command executed successfully
        if ($zipReturnCode !== 0) {
            // Log error or handle accordingly
            Log::error("Failed to zip files: " . implode("\n", $zipOutput));
            return response()->json(['error' => 'Failed to create backup'], 500);
        }

        // Delete the temporary directory
        exec("rm -rf $tempDir");

        // Get the URL for the generated zip file
        $downloadUrl = url($zipFileName);

        // Return the download URL in the API response
        $response = response()->json(['download_url' => $downloadUrl]);

        // Delete the backup file from the public directory
        Storage::delete($zipFileName);

        return $response;
    }


    public function dbDownloadAndFile()
    {
        // Set the database information
        $host = env('DB_HOST');
        $port = env('DB_PORT');
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        // Create a temporary directory to store the dump and files
        $tempDir = tempnam(sys_get_temp_dir(), 'db_dump_');
        unlink($tempDir);
        mkdir($tempDir);

        // Use mysqldump command to create a dump of the database
        exec("mysqldump --host=$host --port=$port --user=$username --password=$password $database > $tempDir/database_dump.sql");

        // Copy the storage files to the temporary directory
        $files = Storage::allFiles();
        foreach ($files as $file) {
            $fileName = basename($file);
            Storage::copy($file, $tempDir . '/' . $fileName);
        }

        // Zip the temporary directory
        $zipFileName = 'backup_' . date('Y-m-d_H-i-s') . '.zip';
        $zipFilePath = public_path($zipFileName);
        $zipCommand = "zip -r $zipFilePath $tempDir";

        // Execute the zip command
        $zipOutput = [];
        $zipReturnCode = 0;
        exec($zipCommand . ' && echo "Zip completed"', $zipOutput, $zipReturnCode);

        // Check if zip command executed successfully
        if ($zipReturnCode !== 0) {
            // Log error or handle accordingly
            Log::error("Failed to zip files: " . implode("\n", $zipOutput));
            return response()->json(['error' => 'Failed to create backup'], 500);
        }

        // Delete the temporary directory
        exec("rm -rf $tempDir");

        // Get the URL for the generated zip file
        // $downloadUrl = url($zipFileName);

        // Return a binary file response that deletes the file after download
        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }
}
