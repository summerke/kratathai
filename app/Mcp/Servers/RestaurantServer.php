<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\GetOrder;
use App\Mcp\Tools\ListMenu;
use App\Mcp\Tools\ListOrders;
use App\Mcp\Tools\ListSlots;
use App\Mcp\Tools\ManagePromotions;
use App\Mcp\Tools\SalesSummary;
use App\Mcp\Tools\SaveDish;
use App\Mcp\Tools\SetDishAvailability;
use App\Mcp\Tools\SetHolidayMode;
use App\Mcp\Tools\SetOpeningHours;
use App\Mcp\Tools\SetSlotCapacity;
use App\Mcp\Tools\UpdateOrderStatus;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Krata Thai')]
#[Version('1.0.0')]
#[Instructions(<<<'MD'
    Manage the restaurant: menu and availability, time slots and capacity, opening hours, orders, holiday mode and sales.
    Answer in the language the user writes in (usually Dutch).

    How to work:
    - Look things up before changing them: dish and option group ids with list_menu, slot times with list_slots,
      order numbers with list_orders. Never guess ids.
    - Before every write (save_dish, set_dish_availability, manage_promotions with save, set_slot_capacity, set_opening_hours with a change,
      update_order_status, set_holiday_mode add/remove), summarise what you are going to change and ask for confirmation.
    - Prices are in euros including VAT: 9% for food and soft drinks, 21% for alcohol.
    - Promotions (manage_promotions) give dishes another price for a period; it applies to orders for slots in that period.
    - "Sold out today" switches back by itself tomorrow; is_active=false takes a dish off the menu.
    - Slots: booked counts paid orders and orders still paying. Lowering a maximum never removes orders already placed.
    - Order flow: paid → in_kitchen → ready_for_pickup (pickup) or out_for_delivery (delivery) → completed.
      Ready and out-for-delivery email the guest by default.
    - Cancelling a paid order only refunds the money when refund=true; ask the user explicitly.
    - Deleting dishes, orders or option groups is not possible here; that is done in the admin at /admin.
    MD)]
class RestaurantServer extends Server
{
    protected array $tools = [
        ListMenu::class,
        SaveDish::class,
        SetDishAvailability::class,
        ManagePromotions::class,
        ListSlots::class,
        SetSlotCapacity::class,
        SetOpeningHours::class,
        ListOrders::class,
        GetOrder::class,
        UpdateOrderStatus::class,
        SetHolidayMode::class,
        SalesSummary::class,
    ];
}
