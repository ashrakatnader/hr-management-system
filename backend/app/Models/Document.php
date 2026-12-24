<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['employee_id','title','category','file_path','file_name','mime_type','file_size','expiry_date','uploaded_by'];
    protected function casts(): array { return ['expiry_date'=>'date']; }
    public function employee() { return $this->belongsTo(Employee::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
