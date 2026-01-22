<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
 
class UserController extends Controller
{ 
    public function index(){
  
        $users = User::orderBy("id")->paginate(10);
        return view('import',compact('users'));
    }
      
  
    /**
    * Import data from Excel/CSV
    */
    public function import(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);
  
         
         try {
 
            $filePath = addslashes(
                str_replace('\\', '/', $request->file('file')->getRealPath())
            );
          DB::table('users')->truncate();
             // Disable checks for speed
            DB::statement('SET @@session.unique_checks = 0');
            DB::statement('SET @@session.foreign_key_checks = 0');
             
            DB::statement("
                LOAD DATA LOCAL INFILE '{$filePath}'
                IGNORE
                INTO TABLE users
                FIELDS TERMINATED BY ','
                ENCLOSED BY '\"'
                LINES TERMINATED BY '\r\n'
                 IGNORE 1 LINES
                (@column1,@column2,@column3)
                SET name=@column2,email=@column3,created_at = NOW(), updated_at = NOW()
            ");
 
     
            // Re-enable checks
            DB::statement('SET @@session.unique_checks = 1');
            DB::statement('SET @@session.foreign_key_checks = 1');
             
            unlink($filePath); // Clean up
 
            return back()->with('success', 'Users Imported successfully!');
 
        } catch (\Exception $e) {
 
            return back()->with('error', 'Error importing file: ' . $e->getMessage());
 
        }
    }
 
}