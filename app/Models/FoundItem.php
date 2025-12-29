<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoundItem extends Model
{
    use HasFactory;
    protected $fillable = [
    'name','category','found_date','location','description','contact_no','image'
];

}
