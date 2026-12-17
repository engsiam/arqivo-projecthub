<?php
namespace Database\Seeders;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $admin = User::updateOrCreate(['email' => 'admin@arqivo.demo'], [
            'name' => 'Shohrab Hossain', 'password' => Hash::make('Admin@123'), 'role' => 'admin']);
        $member = User::updateOrCreate(['email' => 'dev@arqivo.demo'], [
            'name' => 'Arqivo Developer', 'password' => Hash::make('Admin@123'), 'role' => 'member']);
        $clients = collect([
            ['Northwind Retail','Northwind Retail Group','ops@northwind.example'],
            ['BluePeak Logistics','BluePeak Logistics Ltd','it@bluepeak.example'],
            ['MedCare Clinics','MedCare Health','admin@medcare.example'],
            ['EduSpark','EduSpark Learning','hello@eduspark.example'],
        ])->map(fn ($c) => Client::updateOrCreate(['email' => $c[2]],
            ['name' => $c[0], 'company' => $c[1], 'status' => 'active']));
        $projects = [
            [0,'E-commerce Storefront Rebuild','in_progress','high',12500],
            [1,'Fleet Tracking Dashboard','in_progress','urgent',18000],
            [2,'Patient Appointment Portal','review','medium',9400],
            [3,'Course Platform MVP','planning','medium',7600],
            [0,'Inventory Sync API','completed','high',6200],
            [1,'Driver Mobile Companion','on_hold','low',5400],
        ];
        foreach ($projects as $i => $p) {
            $project = Project::updateOrCreate(['name' => $p[1]], [
                'client_id' => $clients[$p[0]]->id, 'status' => $p[2], 'priority' => $p[3],
                'budget' => $p[4], 'deadline' => now()->addDays(14 + $i * 9)->toDateString(),
                'description' => 'Full-stack delivery: Laravel REST API, MySQL schema, React frontend.']);
            foreach (['Database schema & migrations','REST API endpoints','React dashboard screens','QA & deployment'] as $j => $title) {
                Task::updateOrCreate(['project_id' => $project->id, 'title' => $title], [
                    'assignee_id' => $j % 2 ? $member->id : $admin->id,
                    'status' => $j < ($i % 4) ? 'done' : ($j === ($i % 4) ? 'in_progress' : 'todo'),
                    'priority' => $p[3], 'due_date' => now()->addDays(5 + $j * 4)->toDateString()]);
            }
        }
    }
}
