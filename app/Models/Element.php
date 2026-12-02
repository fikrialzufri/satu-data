<?php

namespace App\Models;

use App\Traits\UsesUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class Element extends Model
{
    use HasFactory, SoftDeletes, UsesUuid;

    protected $table = 'element';
    protected $guarded = ['id'];
    protected $fillable = [
        'nama',
        'nama',
        'keterangan',
        'dokumentasi',
        'metadata_pdf',
        'setuju',
        'group_id',
        'unit_id',
        'jenis_data_id',
        'user_id',
    ];
    protected $appends = [
        'kode_hasil',
        'total_sub_element',
    ];

    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function hasJenisData()
    {
        return $this->hasOne(JenisData::class, 'id', 'jenis_data_id');
    }

    public function getJenisDataAttribute()
    {
        if ($this->hasJenisData) {
            return $this->hasJenisData->nama;
        }
    }
    public function hasGroup()
    {
        return $this->hasOne(Group::class, 'id', 'group_id');
    }

    public function getGroupAttribute()
    {
        if ($this->hasGroup) {
            return $this->hasGroup->nama;
        }
    }
    public function getKodeGroupAttribute()
    {
        if ($this->hasGroup) {
            return $this->hasGroup->kode;
        }
    }
    public function hasUnit()
    {
        return $this->hasOne(Unit::class, 'id', 'unit_id');
    }

    public function getUnitAttribute()
    {
        if ($this->hasUnit) {
            return $this->hasUnit->nama;
        }
    }

    public function getJenisUnitAttribute()
    {
        if ($this->hasUnit) {
            return $this->hasUnit->jenis_unit;
        }
    }

    public function hasSubElement()
    {
        return $this->hasMany(SubElement::class, 'element_id');
    }

    public function getTotalSubElementAttribute()
    {
        $total = 0;
        if ($this->hasSubElement) {

            $total = $this->hasSubElement()->count();
        }

        return $total;
    }

    public function getKodeHasilAttribute()
    {
        return $this->kode_group . "." . $this->kode;
    }
}
