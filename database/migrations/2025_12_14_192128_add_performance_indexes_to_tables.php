<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Organizations table indexes
        $this->addIndexIfNotExists('organizations', 'status', 'idx_organizations_status');
        $this->addIndexIfNotExists('organizations', 'slug', 'idx_organizations_slug');

        // Users table indexes
        $this->addIndexIfNotExists('users', 'user_type', 'idx_users_user_type');
        $this->addIndexIfNotExists('users', 'email', 'idx_users_email');

        // Services table indexes
        $this->addIndexIfNotExists('services', 'organization_id', 'idx_services_organization_id');
        $this->addIndexIfNotExists('services', 'is_active', 'idx_services_is_active');
        $this->addCompositeIndexIfNotExists('services', ['organization_id', 'is_active'], 'idx_services_org_active');

        // Bookings table indexes
        $this->addIndexIfNotExists('bookings', 'organization_id', 'idx_bookings_organization_id');
        $this->addIndexIfNotExists('bookings', 'service_id', 'idx_bookings_service_id');
        $this->addIndexIfNotExists('bookings', 'user_id', 'idx_bookings_user_id');
        $this->addIndexIfNotExists('bookings', 'slot_id', 'idx_bookings_slot_id');
        $this->addIndexIfNotExists('bookings', 'status', 'idx_bookings_status');
        $this->addIndexIfNotExists('bookings', 'booking_date', 'idx_bookings_booking_date');
        $this->addCompositeIndexIfNotExists('bookings', ['organization_id', 'status'], 'idx_bookings_org_status');
        $this->addCompositeIndexIfNotExists('bookings', ['organization_id', 'booking_date'], 'idx_bookings_org_date');

        // Slots table indexes
        $this->addIndexIfNotExists('slots', 'organization_id', 'idx_slots_organization_id');
        $this->addIndexIfNotExists('slots', 'team_member_id', 'idx_slots_team_member_id');
        $this->addIndexIfNotExists('slots', 'service_id', 'idx_slots_service_id');
        $this->addIndexIfNotExists('slots', 'status', 'idx_slots_status');
        $this->addIndexIfNotExists('slots', 'date', 'idx_slots_date');
        $this->addCompositeIndexIfNotExists('slots', ['organization_id', 'date', 'status'], 'idx_slots_org_date_status');

        // Payments table indexes
        $this->addIndexIfNotExists('payments', 'booking_id', 'idx_payments_booking_id');
        $this->addIndexIfNotExists('payments', 'organization_id', 'idx_payments_organization_id');
        $this->addIndexIfNotExists('payments', 'status', 'idx_payments_status');
        $this->addIndexIfNotExists('payments', 'payment_date', 'idx_payments_payment_date');

        // Shifts table indexes
        $this->addIndexIfNotExists('shifts', 'organization_id', 'idx_shifts_organization_id');
        $this->addIndexIfNotExists('shifts', 'team_member_id', 'idx_shifts_team_member_id');
        $this->addIndexIfNotExists('shifts', 'day_of_week', 'idx_shifts_day_of_week');

        // Organization users pivot table indexes
        $this->addIndexIfNotExists('organization_users', 'organization_id', 'idx_org_users_organization_id');
        $this->addIndexIfNotExists('organization_users', 'user_id', 'idx_org_users_user_id');

        // Subscription plans indexes
        $this->addIndexIfNotExists('subscription_plans', 'is_active', 'idx_subscription_plans_is_active');

        // Organization subscriptions indexes
        $this->addIndexIfNotExists('organization_subscriptions', 'organization_id', 'idx_org_subscriptions_organization_id');
        $this->addIndexIfNotExists('organization_subscriptions', 'plan_id', 'idx_org_subscriptions_plan_id');
        $this->addIndexIfNotExists('organization_subscriptions', 'is_active', 'idx_org_subscriptions_is_active');
        $this->addCompositeIndexIfNotExists('organization_subscriptions', ['organization_id', 'is_active'], 'idx_org_subscriptions_org_active');
    }

    /**
     * Add index if it doesn't exist
     */
    private function addIndexIfNotExists(string $table, string $column, string $indexName): void
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
            
            if (empty($indexes)) {
                DB::statement("ALTER TABLE {$table} ADD INDEX {$indexName} ({$column})");
                echo "✓ Added index {$indexName} on {$table}.{$column}\n";
            } else {
                echo "- Index {$indexName} already exists on {$table}\n";
            }
        } catch (\Exception $e) {
            echo "✗ Error adding index {$indexName}: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Add composite index if it doesn't exist
     */
    private function addCompositeIndexIfNotExists(string $table, array $columns, string $indexName): void
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
            
            if (empty($indexes)) {
                $columnList = implode(', ', $columns);
                DB::statement("ALTER TABLE {$table} ADD INDEX {$indexName} ({$columnList})");
                echo "✓ Added composite index {$indexName} on {$table}({$columnList})\n";
            } else {
                echo "- Composite index {$indexName} already exists on {$table}\n";
            }
        } catch (\Exception $e) {
            echo "✗ Error adding composite index {$indexName}: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes in reverse order
        $this->dropIndexIfExists('organization_subscriptions', 'idx_org_subscriptions_org_active');
        $this->dropIndexIfExists('organization_subscriptions', 'idx_org_subscriptions_is_active');
        $this->dropIndexIfExists('organization_subscriptions', 'idx_org_subscriptions_plan_id');
        $this->dropIndexIfExists('organization_subscriptions', 'idx_org_subscriptions_organization_id');
        
        $this->dropIndexIfExists('subscription_plans', 'idx_subscription_plans_is_active');
        
        $this->dropIndexIfExists('organization_users', 'idx_org_users_user_id');
        $this->dropIndexIfExists('organization_users', 'idx_org_users_organization_id');
        
        $this->dropIndexIfExists('shifts', 'idx_shifts_day_of_week');
        $this->dropIndexIfExists('shifts', 'idx_shifts_team_member_id');
        $this->dropIndexIfExists('shifts', 'idx_shifts_organization_id');
        
        $this->dropIndexIfExists('payments', 'idx_payments_payment_date');
        $this->dropIndexIfExists('payments', 'idx_payments_status');
        $this->dropIndexIfExists('payments', 'idx_payments_organization_id');
        $this->dropIndexIfExists('payments', 'idx_payments_booking_id');
        
        $this->dropIndexIfExists('slots', 'idx_slots_org_date_status');
        $this->dropIndexIfExists('slots', 'idx_slots_date');
        $this->dropIndexIfExists('slots', 'idx_slots_status');
        $this->dropIndexIfExists('slots', 'idx_slots_service_id');
        $this->dropIndexIfExists('slots', 'idx_slots_team_member_id');
        $this->dropIndexIfExists('slots', 'idx_slots_organization_id');
        
        $this->dropIndexIfExists('bookings', 'idx_bookings_org_date');
        $this->dropIndexIfExists('bookings', 'idx_bookings_org_status');
        $this->dropIndexIfExists('bookings', 'idx_bookings_booking_date');
        $this->dropIndexIfExists('bookings', 'idx_bookings_status');
        $this->dropIndexIfExists('bookings', 'idx_bookings_slot_id');
        $this->dropIndexIfExists('bookings', 'idx_bookings_user_id');
        $this->dropIndexIfExists('bookings', 'idx_bookings_service_id');
        $this->dropIndexIfExists('bookings', 'idx_bookings_organization_id');
        
        $this->dropIndexIfExists('services', 'idx_services_org_active');
        $this->dropIndexIfExists('services', 'idx_services_is_active');
        $this->dropIndexIfExists('services', 'idx_services_organization_id');
        
        $this->dropIndexIfExists('users', 'idx_users_email');
        $this->dropIndexIfExists('users', 'idx_users_user_type');
        
        $this->dropIndexIfExists('organizations', 'idx_organizations_slug');
        $this->dropIndexIfExists('organizations', 'idx_organizations_status');
    }

    /**
     * Drop index if it exists
     */
    private function dropIndexIfExists(string $table, string $indexName): void
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
            
            if (!empty($indexes)) {
                DB::statement("ALTER TABLE {$table} DROP INDEX {$indexName}");
                echo "✓ Dropped index {$indexName} from {$table}\n";
            }
        } catch (\Exception $e) {
            echo "✗ Error dropping index {$indexName}: " . $e->getMessage() . "\n";
        }
    }
};
