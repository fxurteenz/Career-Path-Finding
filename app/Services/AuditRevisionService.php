<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * บริการจัดการประวัติการแก้ไขข้อมูลแบบเก็บหลายเวอร์ชันใน 1 แถวต่อ Entity บนตาราง audit_logs (F01)
 */
class AuditRevisionService
{
    /**
     * จำนวนเวอร์ชันล่าสุดสูงสุดที่เก็บต่อ 1 แถวประวัติ (Ring Buffer)
     */
    public const MAX_VERSIONS = 5;

    /**
     * บันทึกประวัติการแก้ไขลงในแถวเดียวของ audit_logs พร้อมอัปเดตเวอร์ชันล่าสุดแบบปลอดภัยต่อการเขียนพร้อมกัน
     *
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @return array<string, mixed>
     */
    public function recordRevision(
        string $entityType,
        int $entityId,
        string $action,
        string $event,
        string $summary,
        array $before,
        array $after,
        User $actor,
        ?string $ipAddress = null,
    ): array {
        return DB::transaction(function () use (
            $entityType,
            $entityId,
            $action,
            $event,
            $summary,
            $before,
            $after,
            $actor,
            $ipAddress
        ): array {
            $log = AuditLog::query()
                ->where('entity_type', $entityType)
                ->where('entity_id', $entityId)
                ->where('action', $action)
                ->lockForUpdate()
                ->first();

            $details = is_array($log?->details) ? $log->details : [];
            $nextVersion = (int) ($details['latest_version'] ?? 0) + 1;
            $versions = is_array($details['versions'] ?? null) ? $details['versions'] : [];

            $entry = [
                'version' => $nextVersion,
                'event' => $event,
                'summary' => $summary,
                'edited_by' => $actor->id,
                'edited_by_name' => $actor->name,
                'edited_by_email' => $actor->email,
                'edited_at' => now()->toIso8601String(),
                'before' => $before,
                'after' => $after,
            ];

            array_unshift($versions, $entry);
            $versions = array_slice($versions, 0, self::MAX_VERSIONS);

            $updatedDetails = [
                'max_versions' => self::MAX_VERSIONS,
                'latest_version' => $nextVersion,
                'versions' => $versions,
            ];

            if ($log) {
                $log->update([
                    'user_id' => $actor->id,
                    'details' => $updatedDetails,
                    'ip_address' => $ipAddress,
                ]);
            } else {
                AuditLog::create([
                    'user_id' => $actor->id,
                    'action' => $action,
                    'entity_type' => $entityType,
                    'entity_id' => $entityId,
                    'details' => $updatedDetails,
                    'ip_address' => $ipAddress,
                ]);
            }

            return $entry;
        });
    }

    /**
     * ดึงจำนวนเวอร์ชันประวัติที่มีอยู่สำหรับชุด entity_id บนหน้าปัจจุบันใน 1 Query (ใช้ Index)
     *
     * @param  array<int, int>  $entityIds
     * @return array<int, int>
     */
    public function getLatestRevisionsMap(string $entityType, array $entityIds, string $action): array
    {
        if (empty($entityIds)) {
            return [];
        }

        $logs = AuditLog::query()
            ->where('entity_type', $entityType)
            ->where('action', $action)
            ->whereIn('entity_id', $entityIds)
            ->get(['entity_id', 'details']);

        $map = [];
        foreach ($logs as $log) {
            $versions = is_array($log->details['versions'] ?? null) ? $log->details['versions'] : [];
            $map[(int) $log->entity_id] = count($versions);
        }

        return $map;
    }

    /**
     * ดึงรายการเวอร์ชันประวัติทั้งหมด (สูงสุด 5 เวอร์ชันล่าสุด) ของ Entity ที่ระบุ
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEntityRevisions(string $entityType, int $entityId, string $action): array
    {
        $log = AuditLog::query()
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->where('action', $action)
            ->first();

        $versions = $log?->details['versions'] ?? null;

        return is_array($versions) ? $versions : [];
    }

    /**
     * ค้นหาข้อมูลเวอร์ชันประวัติตามหมายเลขเวอร์ชันที่ต้องการ
     *
     * @return array<string, mixed>|null
     */
    public function findRevision(string $entityType, int $entityId, string $action, int $version): ?array
    {
        foreach ($this->getEntityRevisions($entityType, $entityId, $action) as $revision) {
            if ((int) ($revision['version'] ?? 0) === $version) {
                return $revision;
            }
        }

        return null;
    }
}
