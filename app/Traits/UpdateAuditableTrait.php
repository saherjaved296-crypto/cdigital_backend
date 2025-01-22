<?php

// app/Traits/AuditableTrait.php

namespace App\Traits;

use OwenIt\Auditing\Models\Audit;
use Illuminate\Support\Facades\Auth;

trait UpdateAuditableTrait
{
    public static function bootAuditableTrait()
    {
        static::updating(function ($model) {
            $model->auditChanges();
        });
    }

    public function auditChanges()
    {
        // Log changes here using your auditing library or mechanism
        // Example:
        Audit::create([
            'user_id' => Auth::id(),
            'action' => 'update',
            'model' => get_class($this),
            'model_id' => $this->id,
            'changes' => $this->getDirty(), // Get the changed attributes
        ]);
    }
}


?>