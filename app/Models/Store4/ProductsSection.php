<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Store4;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductsSection
 *
 * @property int $id
 * @property string $name_ar
 * @property string $name_en
 *
 * @package App\Models\Base
 */
class ProductsSection extends Model
{
	protected $connection = 'mysql3';
	protected $table = 'products_sections';
	public $timestamps = false;
}
