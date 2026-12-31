<?php

namespace App\Support;

use Illuminate\Support\Str;

class PermissionNames
{
    public static function aliases(): array
    {
        // Historical labels for the standardize_permission_names migration.
        $aliases = [
            'View Users' => 'VIEW_USER_SUBMENU',
            'Create Users' => 'CREATE_USER',
            'Update Users' => 'UPDATE_USER',
            'Delete Users' => 'DELETE_USER',
            'Manage Roles' => 'MANAGE_ROLE',
            'View Roles' => 'VIEW_ROLE',
            'Update Roles' => 'UPDATE_ROLE',
            'Delete Roles' => 'DELETE_ROLE',
            'View Permissions' => 'VIEW_PERMISSION_SUBMENU',
            'Create Permissions' => 'CREATE_PERMISSION',
            'Update Permissions' => 'UPDATE_PERMISSION',
            'Delete Permissions' => 'DELETE_PERMISSION',
            'View User Logs' => 'VIEW_AUDIT_SUBMENU',
            'Delete User Logs' => 'DELETE_AUDIT',
            'Resert Customer Password' => 'RESET_CUSTOMER_PASSWORD_RESET',
            'View Income' => 'VIEW_INCOME_LIST_SUBMENU',
            'Create Income' => 'CREATE_INCOME_LIST',
            'Update Income' => 'UPDATE_INCOME_LIST',
            'Delete Income' => 'DELETE_INCOME_LIST',
            'View Default Settings' => 'VIEW_DEFAULT_SETTINGS_SUBMENU',
            'Create Default Settings' => 'CREATE_DEFAULT_SETTINGS',
            'View All Menu' => 'VIEW_ALL_MENU',
            'Create Menu' => 'CREATE_MENU',
            'Update Menu' => 'UPDATE_MENU',
            'Delete Menu' => 'DELETE_LEVEL_TWO_MENU',
            'View All Api Requests' => 'VIEW_API_REQUEST_SUBMENU',
            'Create Api Requests' => 'CREATE_API_REQUEST',
            'Update Api Requests' => 'UPDATE_API_REQUEST',
            'Delete Api Requests' => 'DELETE_API_REQUEST',
            'View Api Logs' => 'VIEW_API_LOG_SUBMENU',
            'Delete Api Logs' => 'DELETE_API_LOG',
            'View Intergration Mapping' => 'VIEW_INTERGRATION_MAPPING_SUBMENU',
            'Create Intergration Mapping' => 'CREATE_INTERGRATION_MAPPING',
            'Company Registration' => 'CREATE_COMPANY',
            'Delete Company' => 'DELETE_COMPANY',
            'View All Company' => 'VIEW_COMPANY_PROFILE_SUBMENU',
            'View Company' => 'VIEW_COMPANY_PROFILE',
            'Update Company' => 'UPDATE_COMPANY_PROFILE',
            'view-company-users' => 'VIEW_COMPANY_USER',
            'Update Company Users' => 'UPDATE_COMPANY_USER',
            'view-associate-companies' => 'VIEW_ASSOCIATE_COMPANY_SUBMENU',
            'allocate-associates-badges' => 'ALLOCATE_ASSOCIATE_COMPANY',
            'Update Countries' => 'UPDATE_COUNTRY',
            'Delete Countries' => 'DELETE_COUNTRY',
            'Manage Sectors' => 'MANAGE_SECTOR',
            'Delete Sector' => 'DELETE_SECTOR',
            'View Events' => 'VIEW_EXHIBITION_EVENT_SUBMENU',
            'Create Events' => 'CREATE_EXHIBITION_EVENT',
            'Update Events' => 'UPDATE_EXHIBITION_EVENT',
            'Delete Events' => 'DELETE_EXHIBITION_EVENT',
            'View EventPrograms' => 'VIEW_EVENT_PROGRAM_SUBMENU',
            'Create EventPrograms' => 'CREATE_EVENT_PROGRAM',
            'View Event Programs' => 'VIEW_EVENT_PROGRAM',
            'Update Event Programs' => 'UPDATE_EVENT_PROGRAM',
            'Delete Event Programs' => 'DELETE_EVENT_PROGRAM',
            'View Registered Spaces' => 'VIEW_EVENT_SPACE_SUBMENU',
            'Manage Catalogue' => 'MANAGE_CATALOGUE_SETTING',
            'Delete Catalogue' => 'DELETE_CATALOGUE_SETTING',
            'Book Space' => 'BOOK_SPACE',
            'View Products' => 'VIEW_PRODUCT_SUBMENU',
            'Create Products' => 'CREATE_PRODUCT',
            'Update Products' => 'UPDATE_PRODUCT',
            'Delete Products' => 'DELETE_PRODUCT',
            'Manage ExhibitorReports' => 'MANAGE_EXHIBITOR_REPORT',
            'View Product Reports' => 'VIEW_EXHIBITION_PRODUCT_REPORT_SUBMENU',
            'Delete Product Reports' => 'DELETE_EXHIBITION_PRODUCT_REPORT',
            'View Booking Space Categories' => 'VIEW_BOOKING_SPACE_CATEGORIES',
            'Cancel Booking' => 'CANCEL_BOOKING',
            'View Pending Booking' => 'VIEW_PENDING_BOOKING',
            'transfer-booking' => 'TRANSFER_BOOKING_TRANSFER',
            'approve-transfer' => 'APPROVE_BOOKING_TRANSFER',
            'Book Services' => 'BOOK_SERVICES',
            'Book-all-service' => 'BOOK_ALL_SERVICE',
            'Cancel Service Booking' => 'CANCEL_SERVICE_BOOKING',
            'Manage Spaces' => 'MANAGE_SPACES',
            'Delete Spaces' => 'DELETE_PAVILION',
            'Create Booth Categories' => 'CREATE_BOOTH_CATEGORY',
            'Update Booth Categories' => 'UPDATE_BOOTH_CATEGORY',
            'Delete Booth Categories' => 'DELETE_BOOTH_CATEGORY',
            'Delete SpacesCategory' => 'DELETE_EXHIBITION_SPACE_CATEGORY',
            'Delete Street' => 'DELETE_STREET',
            'View Service' => 'VIEW_ADDITIONAL_SERVICE_SUBMENU',
            'Create Services' => 'CREATE_ADDITIONAL_SERVICE',
            'Update Services' => 'UPDATE_ADDITIONAL_SERVICE',
            'Delete Services' => 'DELETE_ADDITIONAL_SERVICE',
            'Manage Invoices' => 'MANAGE_INVOICES',
            'Request ControlNumber' => 'REQUEST_ADVICE_NOTE',
            'Download Invoice' => 'DOWNLOAD_INVOICE',
            'Apply Discount' => 'APPLY_DISCOUNT',
            'Extend Deadline' => 'EXTEND_DEADLINE',
            'Cancel Invoices' => 'CANCEL_INVOICES',
            'approve-discount' => 'APPROVE_ADVICE_NOTE',
            'Manage Payments' => 'MANAGE_PAYMENT',
            'Update Payment Receipt' => 'UPDATE_PAYMENT',
            'view-bank-accounts' => 'VIEW_BANK_ACCOUNT_SUBMENU',
            'Create Bank Accounts' => 'CREATE_BANK_ACCOUNT',
            'Update Bank Accounts' => 'UPDATE_BANK_ACCOUNT',
            'Delete Bank Accounts' => 'DELETE_BANK_ACCOUNT',
            'View Canceled Invoice' => 'VIEW_CANCELED_INVOICE_SUBMENU',
            'View Invoice Balances' => 'VIEW_INVOICE_WITH_BALANCE_SUBMENU',
            'View Badges List' => 'VIEW_BADGES_LIST',
            'Create Exhibitors Badges' => 'CREATE_EXHIBITORS_BADGES',
            'Create Member Badges' => 'CREATE_MEMBER_BADGES',
            'View Member Badges' => 'VIEW_MEMBER_BADGES',
            'Block Member Badges' => 'BLOCK_EXHIBITOR_BADGE',
            'Delete Member Badges' => 'DELETE_EXHIBITOR_BADGE',
            'View Badge Group' => 'VIEW_BADGE_GROUP_SUBMENU',
            'Create Badge Group' => 'CREATE_BADGE_GROUP',
            'Update Badge Group' => 'UPDATE_BADGE_GROUP',
            'Delete Badge Group' => 'DELETE_BADGE_GROUP',
            'Print Exhibitor Badges' => 'PRINT_PRINT_BADGE',
            'View Stickers' => 'VIEW_STICKER_SUBMENU',
            'Create Stickers' => 'CREATE_STICKER',
            'Update Stickers' => 'UPDATE_STICKER',
            'Delete Stickers' => 'DELETE_STICKER',
            'Print Stickers' => 'PRINT_PRINT_STICKER',
            'Manage Sponsorship' => 'MANAGE_SPONSORSHIP',
            'Delete SponsorshipPackages' => 'DELETE_SPONSORSHIP_PACKAGE',
            'Book Sponsorship' => 'BOOK_SPONSORSHIP',
            'Book Sponsorship Package' => 'BOOK_SPONSORSHIP_PACKAGE',
            'View Sponsorship Packages' => 'VIEW_SPONSORSHIP_BOOKING',
            'Delete Sponsorship Packages' => 'DELETE_SPONSORSHIP_BOOKING',
            'View Sponsorship Spaces' => 'VIEW_SPONSORSHIP_SPACE_SUBMENU',
            'Create Sponsorship Spaces' => 'CREATE_SPONSORSHIP_SPACE',
            'Delete Sponsorship Spaces' => 'DELETE_SPONSORSHIP_SPACE',
            'Manage PackageGroups' => 'MANAGE_PACKAGE_GROUP',
            'Manage BookedPackages' => 'MANAGE_CUSTOMER_PACKAGE',
            'Create Customer Packages' => 'CREATE_CUSTOMER_PACKAGE',
            'Update Customer Packages' => 'UPDATE_CUSTOMER_PACKAGE',
            'Delete Customer Packages' => 'DELETE_CUSTOMER_PACKAGE',
            'View Event Sponsors' => 'VIEW_RECOGNIZED_SPONSOR_SUBMENU',
            'Delete Event Sponsors' => 'DELETE_RECOGNIZED_SPONSOR',
            'View Bulk Sms' => 'VIEW_BULK_SMS_SUBMENU',
            'Create Bulk Sms' => 'CREATE_BULK_SMS',
            'Update Bulk Sms' => 'UPDATE_BULK_SMS',
            'Delete Bulk Sms' => 'DELETE_BULK_SMS',
            'View Customer Group' => 'VIEW_CUSTOMER_GROUP_SUBMENU',
            'Create Customer Group' => 'CREATE_CUSTOMER_GROUP',
            'Update Customer Group' => 'UPDATE_CUSTOMER_GROUP',
            'Delete Customer Group' => 'DELETE_CUSTOMER_GROUP',
            'View All Messages' => 'VIEW_MESSAGING_SUBMENU',
            'Delete Messages' => 'DELETE_MESSAGING',
            'Manage Advatisment' => 'MANAGE_ADVATISMENT',
            'Manage Advatisments' => 'MANAGE_ADVATISMENTS',
            'Manage InvoiceReports' => 'MANAGE_INVOICE_REPORTS',
            'Manage CollectionReports' => 'MANAGE_COLLECTION_REPORTS',
            'View Invoice Reports' => 'VIEW_ADVICE_NOTE_REPORT_SUBMENU',
            'view-space-booking-report' => 'VIEW_SPACE_BOOKING_REPORT_SUBMENU',
            'Manage SpaceReports' => 'MANAGE_SPACE_BOOKING_REPORT',
            'View Pavilion Reports' => 'VIEW_PAVILION_REPORT_SUBMENU',
            'View Visitors' => 'VIEW_VISITORS',
            'Manage PromotionEvents' => 'MANAGE_PROMOTION_EVENTS',
            'Manage PromotionEvent' => 'MANAGE_PROMOTION_EVENT',
            'Delete PromotionEvents' => 'DELETE_PROMOTION_EVENT',
            'Manage EventParticipants' => 'MANAGE_EVENT_PARTICIPANT',
            'manage EventParticipants' => 'MANAGE_EVENT_PARTICIPANT',
            'Delete EventParticipants' => 'DELETE_EVENT_PARTICIPANT',
        ];

        $lookup = $aliases;
        $normalized = [];
        foreach ($aliases as $label => $key) {
            $normalized[self::normalize($label)][$key] = true;
        }
        foreach (array_unique(array_values($aliases)) as $key) {
            $lookup[$key] = $key;
        }
        foreach ($normalized as $name => $targets) {
            if (count($targets) === 1) {
                $lookup[$name] ??= array_key_first($targets);
            }
        }

        return $lookup;
    }

    public static function canonical(string $name, ?array $aliases = null): string
    {
        $lookup = $aliases ?? self::aliases();
        $normalized = self::normalize($name);

        return $lookup[$name] ?? $lookup[$normalized] ?? $normalized;
    }

    private static function normalize(string $name): string
    {
        $name = Str::ascii($name);
        $name = preg_replace('/(?<=[a-z0-9])(?=[A-Z])/', '_', $name);

        return strtoupper(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $name), '_'));
    }
}
