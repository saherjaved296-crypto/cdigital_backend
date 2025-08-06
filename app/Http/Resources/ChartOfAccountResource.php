<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChartOfAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'account_number' => $this->account_number,
            'name' => $this->name,
            'created_at' => $this->created_at,
            'account_nature' => $this->account_nature,

            // Related User (creator)
            'createdBy' => $this->createdBy ? [
                'id' => $this->createdBy->id,
                'name' => $this->createdBy->name,
            ] : null,

            // Related Category
            'accountCategory' => $this->accountCategory ? [
                'id' => $this->accountCategory->id,
                'name' => $this->accountCategory->name,
            ] : null,
        ];
    }
}
