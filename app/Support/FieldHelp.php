<?php

namespace App\Support;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

/**
 * Inline "i" help for form fields.
 *
 * A single dictionary of field-name => tooltip is applied to every Filament form
 * field through configureUsing(), so new forms get the info icons automatically.
 */
class FieldHelp
{
    /** @var array<string, string> */
    public const TIPS = [
        'name' => 'Name of this record (for example a product, supplier, store, customer or user name).',
        'code' => 'Unique code for this record. Usually auto-generated — keep it or set your own.',
        'sku' => 'Unique stock-keeping code for this product. Used in search, labels, exports and trace.',
        'category' => 'Product category (primal cut, minced, burger, sausage, kofta, other).',
        'unit' => 'Unit of measure for quantities of this item — usually Kilogram (kg).',
        'default_price' => 'Default selling price per unit (₹/kg). Used for order defaults, stock valuation, wastage value and the expiry-discount suggestion.',
        'reorder_level' => 'Low-stock threshold (kg). Stock below this is flagged Low and included in restock suggestions and "To restock". A shop-specific override can be set under Inventory → Reorder Levels.',
        'shelf_life_days' => 'Days from production until expiry. New manufacturing batches auto-calculate expiry = produced date + shelf life (when expiry is left blank).',
        'is_active' => 'Inactive records are hidden from selections and stock rows.',
        'store_id' => 'Shop this record belongs to. Leave empty only for Plant / Warehouse where allowed — managers are fixed to their own shop.',
        'product_id' => 'Product this line/record refers to. On Daily Sales, the FEFO hint and expiry-discount prompt appear after choosing the product.',
        'quantity_kg' => 'Quantity in kilograms (kg).',
        'rate_per_kg' => 'Selling price per kg. Amount is calculated automatically as quantity × rate.',
        'sale_date' => 'Date the sale was made. Defaults to today.',
        'payment_mode' => 'How the customer paid: Cash, UPI, Card or Credit.',
        'customer_name' => 'Optional customer name for this sale — used in "Top customers" on Shop Performance.',
        'notes' => 'Optional free-text notes (reason, remarks, etc.).',
        'supplier_id' => 'Supplier this lot was received from.',
        'species' => 'Animal species (e.g. pork).',
        'received_at' => 'Date/time received — the lot intake time, or the delivery receipt time on a distribution.',
        'slaughter_date' => 'Date of slaughter (optional, for traceability).',
        'expiry_date' => 'Expiry date. On a manufacturing batch, leave blank to auto-calculate from the product shelf life; on lots/cut batches enter it manually. Stock age and expiry alerts use this date.',
        'cut_type' => 'Type of cut produced from this lot (e.g. mince, belly).',
        'cut_at' => 'Date/time the cutting was done.',
        'produced_at' => 'Date/time the manufacturing batch was produced. Used to auto-calculate expiry.',
        'lot_id' => 'Source lot (optional) — links this record to a supplier lot for traceability and expiry.',
        'cut_batch_id' => 'Source cut batch (optional) — links this record to a cut batch for traceability and expiry.',
        'manufacturing_batch_id' => 'Manufacturing batch (optional) — links this record to a batch; its expiry is copied to stock movements.',
        'from_store_id' => 'Where this stock ships from. Leave empty to ship from the Plant / Warehouse.',
        'to_store_id' => 'Shop that receives this stock.',
        'vehicle_number' => 'Delivery vehicle number (optional).',
        'driver_name' => 'Driver name (optional).',
        'temperature_c' => 'Temperature in °C — the chiller/vehicle reading or delivery temperature.',
        'dispatched_at' => 'When the shipment left the plant/source (optional).',
        'quantity' => 'Quantity for this line in the selected unit.',
        'unit_price' => 'Price per unit for this order line. Defaults to the product price; you can override it.',
        'order_number' => 'Order number. Auto-generated (ORD…) and unique — keep it or change it if your process requires.',
        'customer_id' => 'Customer placing this order.',
        'type' => 'Record type — options depend on the page: e.g. Business/Retail for customers & orders, or the adjustment type for stock adjustments.',
        'status' => 'Current status. Statuses control which actions are available (e.g. Draft → Confirmed → Invoiced → Paid; recall Open → Completed).',
        'location' => 'Where the reading was taken: Cold Room, Plant Chiller, Vehicle / Transport or Store Chiller.',
        'logged_at' => 'Date/time of the temperature reading. Defaults to now.',
        'reason' => 'Reason for the recall — required. Creating a recall for a lot also flags that lot as Recalled.',
        'initiated_at' => 'When the recall was started.',
        'completed_at' => 'When the recall was completed (optional; the Complete action sets it).',
        'month' => 'Target month. A shop can have one target per month; saving an existing shop + month updates it.',
        'target_amount' => 'Monthly sales target in ₹ for this shop.',
        'adjusted_at' => 'Date/time the adjustment applies to.',
        'occurred_at' => 'When the stock movement happened (used for ordering the ledger).',
        'password' => 'Login password. When editing a user, leave blank to keep the current password.',
        'roles' => 'Roles for this user: admin (full access), plant-manager, shop-manager (one shop) or staff. Roles control what the user can see and do.',
        'email' => 'Email address. Users sign in with it; customers/suppliers may receive communications here.',
        'phone' => 'Phone number (optional).',
        'address' => 'Address (optional).',
        'contact_person' => 'Main contact person at this customer/supplier (optional).',
        'country' => 'Country (optional).',
        'manager_name' => 'Name of the shop manager (optional).',
        'tax_id' => 'Tax / GST identification number (optional).',
        'items' => 'The lines in this record. Use "Add item" to add a product, quantity, unit and (optionally) the batch/lot it comes from.',
        'invoice_number' => 'Invoice number — filled in when you press Invoice on a confirmed order.',
        'query' => 'Enter a lot, cut-batch, manufacturing-batch or order code, or a product SKU (e.g. LOT-DEMO-01, CUT-DEMO-01, MFG-DEMO-01, ORD-DEMO-01, PORK-MINCE).',
    ];

    public static function register(): void
    {
        $apply = function ($component): void {
            if (! method_exists($component, 'getHintIcon') || ! method_exists($component, 'getName')) {
                return;
            }

            $name = (string) $component->getName();
            $key = str_contains($name, '.') ? substr($name, strrpos($name, '.') + 1) : $name;
            $tip = self::TIPS[$key] ?? null;

            if (! $tip || $component->getHintIcon() !== null) {
                return;
            }

            $component->hintIcon('heroicon-m-information-circle', tooltip: $tip);
        };

        foreach ([
            TextInput::class,
            Select::class,
            Textarea::class,
            DatePicker::class,
            DateTimePicker::class,
            Toggle::class,
            Repeater::class,
        ] as $class) {
            $class::configureUsing($apply);
        }
    }
}
