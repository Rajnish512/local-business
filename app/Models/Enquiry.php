<?php

namespace App\Models;

use Database\Factories\EnquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property int|null $service_id
 * @property string $message
 * @property Carbon|null $read_at
 * @property Carbon|null $created_at
 */
#[Fillable(['name', 'email', 'phone', 'service_id', 'message', 'read_at'])]
class Enquiry extends Model
{
    /** @use HasFactory<EnquiryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    /**
     * On the public demo anyone can open the admin, so enquirers' contact
     * details are partly hidden there.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = parent::toArray();
        if (config('business.demo')) {
            if (is_string($data['email'] ?? null)) {
                [$user, $domain] = array_pad(explode('@', $data['email'], 2), 2, '');
                $data['email'] = mb_substr($user, 0, 1).'•••@'.$domain;
            }
            if (is_string($data['phone'] ?? null) && $data['phone'] !== '') {
                $digits = preg_replace('/\D/', '', $data['phone']) ?? '';
                $data['phone'] = strlen($digits) >= 4 ? substr($digits, 0, 2).str_repeat('•', strlen($digits) - 4).substr($digits, -2) : '••••';
            }
        }

        return $data;
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
