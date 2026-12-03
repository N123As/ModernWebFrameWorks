<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class AuthSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void {
        foreach(json_decode(file_get_contents(dirname(base_path()).'/.local/accounts.json'),true,512,JSON_THROW_ON_ERROR) as $account) {
            if(User::where('email',$account['email'])->exists()) continue;
            $user=new User();$user->name=$account['name'];$user->email=$account['email'];$user->role=$account['role'];$user->password=$account['password'];$user->save();
        }
    }
}
