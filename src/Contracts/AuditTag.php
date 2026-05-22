<?php

namespace OwenIt\Auditing\Contracts;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @mixin \OwenIt\Auditing\Models\Audit
 */
interface AuditTag
{
    /**
     * Get the current connection name for the model.
     *
     * @return string|null
     */
    public function getConnectionName();

    /**
     * Get the table associated with the model.
     *
     * @return string
     */
    public function getTable();

    /**
     * Get the audits associated with a tag.
     *
     * @return BelongsToMany
     */
    public function audits();
}
