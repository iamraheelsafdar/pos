# Dynamic Inventory System - How It Works

## Overview
The POS system has an **automatic, dynamic inventory management system** that deducts inventory items when orders are completed. This happens automatically without any manual intervention.

## How It Works

### 1. **Setup Phase - Linking Items to Ingredients**

Before the system can automatically deduct inventory, you need to set up which inventory items are used to make each menu item:

1. **Create Inventory Items** (e.g., "Flour", "Sugar", "Milk", "Cheese", etc.)
   - Each inventory item has a `stock` quantity
   - Example: "Cheese" with 10 kg in stock

2. **Create Menu Items** (e.g., "Cheese Pizza", "Burger", etc.)
   - These are the items customers order

3. **Link Menu Items to Inventory Items** (Item Ingredients)
   - For each menu item, specify which inventory items it uses
   - Specify how much of each inventory item is needed
   - Example: "Cheese Pizza" requires:
     - 0.2 kg of "Cheese"
     - 0.3 kg of "Flour"
     - 0.1 liter of "Milk"

### 2. **Automatic Deduction Process**

When an order is created or its status changes to **"paid"** or **"completed"**, the system automatically:

#### Step 1: Load Order Items
- Gets all items in the order (e.g., 2x Cheese Pizza, 1x Burger)

#### Step 2: Find Ingredients for Each Item
- For each ordered item, finds its linked ingredients
- Example: "Cheese Pizza" → finds it needs Cheese, Flour, Milk

#### Step 3: Calculate Required Quantities
- Multiplies ingredient quantity by order quantity
- Example: 
  - Order: 2x Cheese Pizza
  - Each pizza needs 0.2 kg Cheese
  - Total needed: 0.2 × 2 = 0.4 kg Cheese

#### Step 4: Check Stock Availability
- Checks if enough inventory is available
- If not enough stock → throws error and prevents order completion

#### Step 5: Deduct Inventory
- Automatically reduces the stock of each inventory item
- Example: Cheese stock goes from 10 kg → 9.6 kg

#### Step 6: Record Usage
- Creates a record in `inventory_usage` table for tracking
- Records: what was used, how much, for which order

### 3. **Example Flow**

**Scenario:** Customer orders 2 Cheese Pizzas

1. **Order Created** with status "pending"
   - Inventory: NOT deducted yet

2. **Order Status Changed to "paid"**
   - System automatically:
     - Finds: Cheese Pizza needs 0.2 kg Cheese per pizza
     - Calculates: 2 pizzas × 0.2 kg = 0.4 kg Cheese needed
     - Checks: Is 0.4 kg available? (Yes, if stock ≥ 0.4 kg)
     - Deducts: 0.4 kg from Cheese inventory
     - Records: Usage entry created

3. **Result:**
   - Order is marked as paid
   - Inventory automatically updated
   - Usage history recorded

### 4. **Database Structure**

```
Items (Menu Items)
  └── ItemIngredients (Links Items to Inventory)
       └── InventoryItems (Raw Materials)
            └── stock (Current quantity)
```

**Relationships:**
- `Item` has many `ItemIngredient`
- `ItemIngredient` belongs to `Item` and `InventoryItem`
- `InventoryItem` has `stock` (current quantity)

### 5. **Key Features**

✅ **Automatic**: No manual inventory updates needed  
✅ **Real-time**: Stock updates immediately when order is paid  
✅ **Accurate**: Calculates exact quantities based on recipes  
✅ **Trackable**: Every deduction is recorded in usage history  
✅ **Safe**: Prevents orders if insufficient stock  
✅ **Multi-item**: Handles orders with multiple different items  

### 6. **When Inventory is Deducted**

Inventory is automatically deducted when:
- Order status changes from any status → **"paid"**
- Order status changes from any status → **"completed"**
- Order is created with status **"paid"** or **"completed"**

Inventory is **NOT** deducted for:
- Orders with status "pending"
- Orders with status "cancelled"

### 7. **Preventing Double Deduction**

The system is smart and prevents double deduction:
- If order status changes from "paid" → "completed", inventory is NOT deducted again
- Only deducts when transitioning TO paid/completed from a non-paid/completed status

### 8. **Error Handling**

If there's insufficient stock:
- Order status change is **blocked**
- Error message: "Insufficient inventory stock for [Item Name]. Required: X, Available: Y"
- Inventory remains unchanged
- Order remains in previous status

## Setup Instructions

To use the dynamic inventory system:

1. **Create Inventory Items** (Inventory Management page)
   - Add all raw materials/ingredients you use
   - Set initial stock quantities

2. **Create Menu Items** (Items page)
   - Add all menu items customers can order

3. **Link Items to Ingredients** (Item Ingredients - via API or future UI)
   - For each menu item, specify:
     - Which inventory items it uses
     - How much of each (quantity_used)

4. **Start Taking Orders**
   - When orders are paid/completed, inventory automatically deducts!

## Benefits

- ✅ No manual inventory tracking needed
- ✅ Always accurate stock levels
- ✅ Automatic cost calculation
- ✅ Complete audit trail
- ✅ Prevents overselling
- ✅ Real-time stock updates

