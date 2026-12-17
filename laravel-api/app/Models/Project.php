<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Project extends Model {
    protected $fillable = ['client_id','name','description','status','priority','budget','deadline'];
    protected $casts = ['budget' => 'decimal:2', 'deadline' => 'date'];
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }
    public function progress(): int {
        $total = $this->tasks()->count();
        return $total === 0 ? 0 : (int) round($this->tasks()->where('status','done')->count() / $total * 100);
    }
}
