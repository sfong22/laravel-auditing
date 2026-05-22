<?php

namespace OwenIt\Auditing\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $tag
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class AuditTag extends Model implements \OwenIt\Auditing\Contracts\AuditTag
{
    use \OwenIt\Auditing\AuditTag;

    /**
     * {@inheritdoc}
     */
    protected $guarded = [];

    /**
     * {@inheritdoc}
     */
    protected $casts = [];
}
