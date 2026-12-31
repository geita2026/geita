<?php

namespace Tests\Feature;

use App\Models\advice_note\advice_notes;
use App\Models\advice_note\particulars;
use App\Models\setting\DefaultSettings;
use App\Traits\BillingTrait;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InvoiceVatTest extends TestCase
{
    public function test_vat_setting_controls_new_bills_and_printed_totals()
    {
        config(['database.default' => 'vat_test', 'database.connections.vat_test' => [
            'driver' => 'sqlite', 'database' => ':memory:',
        ]]);
        DB::statement('CREATE TABLE default_settings (default_setting_id TEXT)');
        DB::table('default_settings')->insert(['default_setting_id' => 'settings']);
        $migration = require database_path('migrations/2026_12_31_000000_add_vat_enabled_to_default_settings.php');
        $migration->up();
        $this->assertTrue(DefaultSettings::vatEnabled());

        DB::statement('CREATE TABLE advice_notes (advice_note_id TEXT, vat INTEGER, total_amount REAL, total_vat_amount REAL, balance REAL, currency TEXT)');
        DB::statement('CREATE TABLE particulars (advice_note_id TEXT, particular_quantity INTEGER, cost_for_one_particular REAL, type_of_currency TEXT)');
        $billing = new class { use BillingTrait; };

        foreach ([0, 1] as $enabled) {
            DefaultSettings::query()->update(['vat_enabled' => $enabled]);
            $id = 'INV-'.$enabled;
            advice_notes::create(['advice_note_id' => $id, 'vat' => (int) DefaultSettings::vatEnabled()]);
            particulars::create(['advice_note_id' => $id, 'particular_quantity' => 2,
                'cost_for_one_particular' => 50, 'type_of_currency' => 'TZS']);
            $billing->CreateBill($id);
            $item = advice_notes::findOrFail($id);
            $this->assertEquals($enabled ? 18 : 0, $item->total_vat_amount);
            $this->assertEquals($enabled ? 118 : 100, $item->balance);

            DefaultSettings::query()->update(['vat_enabled' => !$enabled]);
            $html = view('advice_note.invoice', [
                'item' => $item, 'invoicePdf' => true,
                'particulars' => particulars::where('advice_note_id', $id)->get(),
            ])->render();
            $this->assertSame((bool) $enabled, str_contains($html, 'VAT'));
            $this->assertStringContainsString($enabled ? 'TZS 118.00' : 'TZS 100.00', $html);
        }
    }
}
