<?php
namespace Tests\Feature;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ProjectHubApiTest extends TestCase {
    use RefreshDatabase;
    private string $adminEmail = '';
    private function admin(): User {
        $this->adminEmail = 'admin'.uniqid().'@arqivo.demo';
        return User::factory()->create(['role' => 'admin', 'email' => $this->adminEmail]);
    }
    public function test_health_is_public(): void {
        $this->getJson('/api/health')->assertOk()->assertJsonPath('status', 'ok');
    }
    public function test_login_issues_sanctum_token(): void {
        $this->admin();
        $this->postJson('/api/login', ['email' => $this->adminEmail, 'password' => 'password'])
            ->assertOk()->assertJsonStructure(['token', 'user']);
    }
    public function test_login_rejects_wrong_password(): void {
        $this->admin();
        $this->postJson('/api/login', ['email' => $this->adminEmail, 'password' => 'wrong'])
            ->assertUnprocessable();
    }
    public function test_guest_cannot_list_projects(): void {
        $this->getJson('/api/projects')->assertUnauthorized();
    }
    public function test_admin_can_create_client_project_and_task(): void {
        $admin = $this->admin();
        $client = $this->actingAs($admin)->postJson('/api/clients', [
            'name' => 'Acme', 'company' => 'Acme Ltd', 'email' => 'a@acme.example'])
            ->assertCreated()->json();
        $project = $this->actingAs($admin)->postJson('/api/projects', [
            'client_id' => $client['id'], 'name' => 'Website', 'status' => 'in_progress',
            'priority' => 'high', 'budget' => 5000])->assertCreated()->json();
        $this->actingAs($admin)->postJson('/api/tasks', [
            'project_id' => $project['id'], 'title' => 'Build API', 'status' => 'todo'])
            ->assertCreated()->assertJsonPath('title', 'Build API');
        $this->actingAs($admin)->getJson('/api/dashboard')->assertOk()
            ->assertJsonPath('projects', 1)->assertJsonPath('tasks', 1);
    }
    public function test_validation_rejects_bad_project(): void {
        $this->actingAs($this->admin())->postJson('/api/projects', ['name' => 'X'])
            ->assertUnprocessable()->assertJsonValidationErrors(['client_id']);
    }
    public function test_member_cannot_delete_but_admin_can(): void {
        $client = Client::create(['name'=>'A','company'=>'A Ltd','email'=>'x@a.example']);
        $member = User::factory()->create(['role' => 'member']);
        $this->actingAs($member)->deleteJson("/api/clients/{$client->id}")->assertForbidden();
        $this->actingAs($this->admin())->deleteJson("/api/clients/{$client->id}")->assertOk();
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }
    public function test_project_search_and_status_filter(): void {
        $client = Client::create(['name'=>'A','company'=>'A Ltd','email'=>'y@a.example']);
        Project::create(['client_id'=>$client->id,'name'=>'Alpha Site','status'=>'in_progress']);
        Project::create(['client_id'=>$client->id,'name'=>'Beta App','status'=>'planning']);
        $this->actingAs($this->admin())->getJson('/api/projects?search=Alpha')
            ->assertOk()->assertJsonPath('total', 1);
        $this->actingAs($this->admin())->getJson('/api/projects?status=planning')
            ->assertOk()->assertJsonPath('total', 1);
    }
}
