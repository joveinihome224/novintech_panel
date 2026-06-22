<?php

/**
 * Created by Reliese Model.
 */

namespace NovinTech\AdminBuilder\Core\Admin\app\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class Admin
 *
 * @property int $id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $mobile
 * @property int $login_type
 * @property string $username
 * @property string $password
 * @property int|null $image
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int $status
 * @property int $sort
 * @property string $email
 * @property Carbon|null $email_verify
 * @property Carbon|null $mobile_verify
 *
 * @package App\Models
 */
class Admin extends Authenticatable
{
	use SoftDeletes;
    use HasRoles;
	protected $table = 'admins';
    protected $guard_name = "admin";

	protected $casts = [
		'login_type' => 'int',
		'image' => 'int',
		'status' => 'int',
		'sort' => 'int',
		'email_verify' => 'datetime',
		'mobile_verify' => 'datetime'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'first_name',
		'last_name',
		'mobile',
		'login_type',
		'username',
		'password',
		'image',
		'status',
		'sort',
		'email',
		'email_verify',
		'mobile_verify'
	];
}
