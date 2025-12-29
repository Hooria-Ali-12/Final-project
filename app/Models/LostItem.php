<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LostItem extends Model
{
    use HasFactory;
    protected $fillable = ['name','category','lost_date','location','description','image','contact_no'];
}
