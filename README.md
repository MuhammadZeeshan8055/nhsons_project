# NH v3 — Code Study Guide (Beginner)

This file is **not** a Laravel install manual. It is a study notebook for **this** project: how data is stored, how we fetch it, and which helper functions already exist.

Read this first. Then open the matching PHP file and compare. After that you can change small things yourself.

---

## 1. What this app does

NH & Sons inventory + sales system.

| Everyday word | What it is in this code |
|---|---|
| Stock / items | `Product` |
| Product group (NH, STS, Classic…) | `Category` |
| Buyer | `Customer` |
| Customer account (bills + payments) | `Ledger` |
| Sale (stock going out) | `Product_Keluar` (table: `product_keluar`) |
| Purchase (stock coming in) | `Product_Masuk` (table: `product_masuk`) |
| Sale waiting for admin approval | `PendingOrder` |
| EasyPaisa / JazzCash / Bank accounts | `Payment` |
| Admin / salesperson login | `User` |

---

## 2. How one request travels (always the same)

Example: user opens **Stock**.

1. Browser hits a URL.
2. `routes/web.php` says which controller method to run.
3. The **controller** talks to the **model** (database).
4. The controller sends data to a **Blade view** (`resources/views/...`).
5. HTML is shown.

```
URL  →  routes/web.php  →  Controller  →  Model (DB)  →  Blade view
```

If you add a new page, you almost always touch those 4 places.

---

## 3. Where files live

| What you want | Folder |
|---|---|
| Database tables as PHP classes | `app/` (models sit here, **not** in `app/Models`) |
| Page logic | `app/Http/Controllers/` |
| Reusable functions | `app/Helpers/` |
| URLs | `routes/web.php` |
| HTML pages | `resources/views/` |
| Menu (sidebar) | `resources/views/layouts/sidebar.blade.php` |
| Table structure | `database/migrations/` |

Models use namespace `App`, for example:

```php
use App\Product;
use App\Customer;
use App\Ledger;
use App\Category;
use App\Helpers\LedgerHelper;
```

Put that `use` line at the **top** of the controller, then you can write `Product::all()`.

---

## 4. Column names in THIS project (easy to get wrong)

Many fields are Indonesian. Do **not** write `name` or `price` for products. The real names are:

### Product (`products` table)

- `id`
- `category_id`
- `nama` — product name
- `harga` — selling price
- `cost_price` — cost
- `qty` — stock quantity
- `image`

### Customer (`customers` table)

- `id`
- `nama` — customer name
- `alamat` — address
- `email`
- `telepon` — phone (11 digits, like `03025330704`)

### Category (`categories` table)

- `id`
- `name` — category **does** use English `name`

### Ledger (`ledgers` table)

- `customer_id`
- `salesman_id` — which user (salesperson)
- `bill_number`
- `bill_amount` — what the customer owes on this row
- `amount_paid` — what was paid on this row
- `payment_method` — `cash`, `easypaisa`, `jazzcash`, `bank_account`
- `payment_account` — id from `payments` table (null for cash)
- `description`
- `transaction_date`

### Sale out (`product_keluar` table) — model `Product_Keluar`

- `bill_number`
- `product_id`
- `customer_id`
- `user_id` — salesperson
- `qty`
- `cost_price`
- `price`
- `total`
- `tanggal` — date

**Outstanding for one customer** = sum of `bill_amount` minus sum of `amount_paid`.

---

## 5. The syntax you will copy every time

This project uses **Eloquent**. Think of the model name as the table.

```php
// ALL rows
$products = Product::all();

// ONE row by id (null if missing)
$product = Product::find($id);

// ONE row by id (error page if missing)
$product = Product::findOrFail($id);

// FILTER then get many
$products = Product::where('category_id', 5)->get();

// FILTER then get one
$customer = Customer::where('nama', 'Ali')->first();

// CREATE
Product::create([
    'category_id' => 1,
    'nama'        => 'Spacer 2mm',
    'harga'       => 100,
    'cost_price'  => 70,
    'qty'         => 50,
]);

// UPDATE
$product = Product::findOrFail($id);
$product->update(['qty' => 40]);

// DELETE
Product::destroy($id);
```

### Send data to a Blade page

```php
return view('products.index', compact('products'));
```

In the Blade file you then use `$products`.

### Dropdown list (id => name) — used a lot in this project

```php
$products  = Product::orderBy('nama', 'ASC')->pluck('nama', 'id');
$customers = Customer::orderBy('nama', 'ASC')->pluck('nama', 'id');
$users     = User::orderBy('name', 'ASC')->pluck('name', 'id');
```

That gives: `[1 => 'Spacer 2mm', 2 => 'Clip ...']` — perfect for `<select>`.

### Load related data in one query (`with`)

```php
$products = Product::with('category')->get();
// then: $product->category->name

$ledgers = Ledger::with(['customer', 'salesman', 'paymentAccount'])->get();
// then: $ledger->customer->nama
```

Without `with()`, Laravel still can load `$product->category`, but it does extra queries. Prefer `with()`.

---

## 6. Products — copy these

### Get all products

```php
$products = Product::all();
```

### All products + their category (this is what Stock page does)

```php
$products = Product::with('category')->get();
```

See: `ProductController@index`

### Products of one category

```php
$products = Product::where('category_id', $categoryId)
    ->orderBy('nama', 'ASC')
    ->get(['id', 'nama']);
```

See: `ProductMasukController@getProductsByCategory`  
URL already exists: `/products-by-category/{categoryId}`

### One product

```php
$product = Product::findOrFail($id);
echo $product->nama;
echo $product->harga;
echo $product->qty;
```

### Products grouped by category (Stock page)

```php
$products = Product::with('category')->get();

$grouped = $products->groupBy(function ($product) {
    return $product->category ? $product->category->name : 'Uncategorized';
});
```

### Stock value (price × qty)

```php
$totalBalance = $products->sum(function ($product) {
    return $product->harga * $product->qty;
});
```

### Create / update / delete product

```php
Product::create($request->all());          // store
$product->update($request->all());         // update
Product::destroy($id);                     // delete
```

Controller: `app/Http/Controllers/ProductController.php`  
Page: `resources/views/products/index.blade.php`  
URL: `/products`

---

## 7. Categories

### All categories (custom order used in dropdowns)

```php
$categories = Category::ordered()->pluck('name', 'id');
```

`ordered()` is a **scope** on the Category model. It puts NH, STS, Classic, etc. in a fixed order. Always use this for dropdowns instead of `Category::all()`.

### All categories, no special order

```php
$categories = Category::all();
```

### Products that belong to a category (from CategoryController)

```php
$products = Product::where('category_id', $id)->get();
```

Note: `CategoryController@getProducts` currently selects columns `name` and `price`. Those columns **do not exist** on products. Use `nama` and `harga` (or `id`, `nama` like the sale/purchase pages).

Controller: `CategoryController.php`  
URL: `/categories`

---

## 8. Customers

### All customers

```php
$customers = Customer::all();
```

### For a dropdown

```php
$customers = Customer::orderBy('nama', 'ASC')->pluck('nama', 'id');
```

### One customer

```php
$customer = Customer::findOrFail($id);
```

### This customer's ledger rows (relationship)

```php
$customer = Customer::with('ledgers')->findOrFail($id);
$entries  = $customer->ledgers;
```

Or without loading the customer first:

```php
$entries = Ledger::where('customer_id', $id)->get();
```

### Create customer

Required in this project: `nama` and `telepon` (11 digits).

```php
Customer::create($request->all());
```

### Do not delete a customer who has ledger rows

This check already exists in `CustomerController@destroy`:

```php
if ($customer->ledgers()->exists()) {
    // stop — customer has ledger records
}
```

Controller: `CustomerController.php`  
URL: `/customers`  
DataTables JSON: `/apiCustomers`

---

## 9. Ledgers (customer account)

A ledger **row** is either:

- a **bill** (`bill_amount` > 0), or
- a **payment** (`amount_paid` > 0), or
- both on the same row.

### All ledger rows

```php
$ledgers = Ledger::all();
```

### All rows of one customer, oldest first (running balance style)

```php
$entries = Ledger::where('customer_id', $customerId)
    ->orderBy('transaction_date', 'asc')
    ->orderBy('id', 'asc')
    ->get();
```

### With customer name + payment account

```php
$entries = Ledger::with(['customer', 'paymentAccount'])
    ->where('customer_id', $customerId)
    ->get();
```

### Running balance (copy this pattern)

```php
$running = 0;
$entries = $entries->map(function ($entry) use (&$running) {
    $running += $entry->bill_amount - $entry->amount_paid;
    $entry->running_balance = $running;
    return $entry;
});
```

### Outstanding (how much they still owe)

**Use the helper** (it does SUM bill − SUM paid):

```php
use App\Helpers\LedgerHelper;

$query = Ledger::where('customer_id', $customerId);
$outstanding = LedgerHelper::outstandingBalance($query);
```

### Filter by salesperson (bill-wise)

Salesperson reports only show **their** bills, even if the customer is shared.

```php
$query = Ledger::where('customer_id', $customerId);
LedgerHelper::applySalespersonFilter($query, $salespersonId);
$entries = $query->get();
```

### Filter by date

```php
LedgerHelper::applyDateFilter($query, $dateFrom, $dateTo);
```

### Create a ledger row

```php
Ledger::create([
    'customer_id'      => 1,
    'salesman_id'      => auth()->id(),
    'bill_amount'      => 5000,
    'amount_paid'      => 2000,
    'payment_method'   => 'cash',   // or easypaisa / jazzcash / bank_account
    'payment_account'  => null,     // required for wallet/bank, null for cash
    'description'      => 'Partial payment',
    'transaction_date' => now()->toDateString(),
]);
```

Controller: `LedgerController.php`  
Helper: `app/Helpers/LedgerHelper.php`  
Page: `resources/views/ledger/index.blade.php`  
URL: `/ledger`  
DataTables JSON: `/api/ledger` or `/apiLedger`

---

## 10. Sales (product_keluar) and purchases (product_masuk)

### All sale lines

```php
$sales = Product_Keluar::all();
```

### Sale lines with product + customer + salesperson

```php
$sales = Product_Keluar::with(['product', 'customer', 'user'])->get();
```

### One bill (many product lines share the same bill_number)

```php
$lines = Product_Keluar::where('bill_number', 'MA101')->get();
```

### Create a sale line (also reduce stock — this is the project pattern)

```php
Product_Keluar::create([
    'bill_number' => 'MA101',
    'product_id'  => $productId,
    'customer_id' => $customerId,
    'user_id'     => auth()->id(),
    'qty'         => $qty,
    'cost_price'  => $cost,
    'price'       => $price,
    'total'       => $qty * $price,
    'tanggal'     => $date,
]);

$product = Product::findOrFail($productId);
$product->qty -= $qty;
$product->save();
```

When a sale is saved, this project also usually creates a **Ledger** row for that bill. See `ProductKeluarController` and `PendingOrderController@approve`.

### Purchases (stock in)

```php
$purchases = Product_Masuk::with(['product', 'supplier'])->get();
```

Creating a purchase **adds** to `product.qty`. See `ProductMasukController`.

Admin sale order page: `/productsOut`  
Purchase page: `/productsIn` (limited to one admin email in the sidebar)

---

## 11. Pending sale orders (staff → admin)

Staff create an order. Admin approves. On approve:

1. Rows are written to `product_keluar`
2. Product `qty` is reduced
3. A ledger bill row is created
4. Order status becomes `approved`

### All pending orders

```php
$orders = PendingOrder::pending()->get();
// same as: PendingOrder::where('status', 'pending')->get()
```

Statuses: `pending`, `approved`, `rejected`

### One order with items, customer, payments (receipt uses this)

```php
use App\Helpers\ReceiptHelper;

$order = ReceiptHelper::getOrder($id);
```

Or by hand:

```php
$order = PendingOrder::with([
    'items.product',
    'items.category',
    'customer',
    'user',
    'paymentSplits',
])->findOrFail($id);
```

### Staff: only my orders

```php
$orders = PendingOrder::where('user_id', auth()->id())->orderBy('id', 'desc')->get();
```

Admin list: `/pending-orders`  
Staff list: `/my-sale-orders`  
Controller: `PendingOrderController.php`

---

## 12. Payments (EasyPaisa / JazzCash / Bank)

### Active accounts for dropdowns

```php
use App\Helpers\PaymentHelper;

$paymentOptions = PaymentHelper::paymentOptions();
// $paymentOptions['methods']
// $paymentOptions['accounts']['easypaisa']  etc.
```

### All payment accounts

```php
$payments = Payment::all();
$active   = Payment::active()->orderBy('sort_order')->get();
```

`active()` means `is_active = 1`.

### Show a nice label

```php
$payment->displayLabel();
// example: "0300... · Shop EasyPaisa"
```

```php
PaymentHelper::formatPaymentLabel('easypaisa', $accountId, $paymentsById);
```

### Check a payment before saving

```php
$result = PaymentHelper::validateSinglePayment($method, $accountId, $amountPaid);
if (!empty($result['error'])) {
    // show $result['error']
}
// else use $result['payment_method'] and $result['payment_account']
```

Controller: `PaymentController.php`  
URL: `/payments`

---

## 13. Users (login accounts)

```php
$users = User::all();
$users = User::orderBy('name', 'ASC')->pluck('name', 'id');
$user  = User::find($id);

auth()->user();          // currently logged in
auth()->id();            // their id
auth()->user()->role;    // 'admin' | 'staff' | 'hafiz'
auth()->user()->name;
```

Roles in the sidebar:

- **admin** — full menu
- **staff** and **hafiz** — Stock, Customers, Ledger, Sale Order only

Check in a controller:

```php
if (auth()->user()->role === 'admin') {
    // ...
}

if (in_array(auth()->user()->role, ['staff', 'hafiz'], true)) {
    // salesperson screens
}
```

---

## 14. Custom helpers (use these, do not copy-paste the same logic)

All live in `app/Helpers/`. Call them with `ClassName::method()`.

### `LedgerHelper`

| Method | What it does |
|---|---|
| `customerIdsForSalesperson($id)` | Customer ids this salesperson sold to / entered in ledger |
| `billNumbersForSalesperson($id)` | Bill numbers this salesperson created |
| `customersForFilter($id = null)` | Dropdown list of customers (optional salesperson filter) |
| `applySalespersonFilter($query, $id)` | Limit a ledger query to that salesperson's bills |
| `applyDateFilter($query, $from, $to)` | Filter ledger by `transaction_date` |
| `outstandingBalance($query)` | `SUM(bill_amount) - SUM(amount_paid)` |
| `sharedCustomerIds($id)` | Customers this salesperson shares with others |
| `sharedCustomersSummary($id)` | Shared customers + this salesperson's outstanding |
| `customersSharedAcrossSalespersons()` | All customers sold by more than one salesperson |

### `BillNumberHelper`

```php
use App\Helpers\BillNumberHelper;

$next = BillNumberHelper::nextForUser(auth()->id());
// "Muhammad Ali" → MA101, MA102, ...
```

Looks at both `product_keluar` and `pending_orders` so numbers do not clash.

### `PaymentHelper`

| Method | What it does |
|---|---|
| `paymentOptions()` | Methods + active accounts for forms |
| `methodLabels()` | `cash` → `Cash`, etc. |
| `validateSinglePayment(...)` | Check method + account + amount |
| `formatPaymentLabel(...)` | Text for tables / receipts |

### `ReceiptHelper`

| Method | What it does |
|---|---|
| `getOrder($id)` | Load order with items, customer, payments |
| `money($amount)` | `1234.50` |
| `date($value)` | `22/07/2026` |
| `shortName($name, $max)` | Cut long product names |
| `balance($order)` | grand total − paid |
| `paymentText($order)` | `Cash` or `EasyPaisa → ...` |
| `shareText($order)` | WhatsApp / share message |
| `whatsappUrl($order)` | `wa.me` link |
| `whatsappPhone($phone)` | `0300...` → `92300...` |
| `developerCredit()` | Footer text (edit here once) |

To change receipt / WhatsApp wording, edit `app/Helpers/ReceiptHelper.php` only.

---

## 15. Relationships (how tables are linked)

You already have these on the models. Use them instead of writing extra `where` when you have the parent object.

```php
$product->category;              // Category
$customer->ledgers;              // collection of Ledger
$ledger->customer;               // Customer
$ledger->salesman;               // User
$ledger->paymentAccount;         // Payment

$sale->product;                  // Product_Keluar → Product
$sale->customer;
$sale->user;

$purchase->product;              // Product_Masuk → Product
$purchase->supplier;

$order->items;                   // PendingOrderItem rows
$order->paymentSplits;           // PendingOrderPayment rows
$order->customer;
$order->user;
$order->approver;

$item->product;                  // PendingOrderItem → Product
$item->category;
```

---

## 16. How a typical controller method looks

Open any controller. You will see this shape:

```php
public function index()
{
    $products  = Product::orderBy('nama', 'ASC')->pluck('nama', 'id');
    $customers = Customer::orderBy('nama', 'ASC')->pluck('nama', 'id');

    return view('some_folder.index', compact('products', 'customers'));
}
```

JSON for DataTables (tables on the page load data this way):

```php
public function apiProducts()
{
    $query = Product::query();

    return Datatables::of($query)
        ->addColumn('category_name', function ($product) {
            return $product->category->name;
        })
        ->make(true);
}
```

Validate then save:

```php
$this->validate($request, [
    'nama'    => 'required|string',
    'telepon' => 'required|regex:/^[0-9]{11}$/',
]);

Customer::create($request->all());

return response()->json([
    'success' => true,
    'message' => 'Customer Created',
]);
```

---

## 17. How to add a small new thing (checklist)

Example: a new page that lists all products with low stock.

1. **Write the query** (you already know this from section 6):

   ```php
   $products = Product::where('qty', '<', 10)->orderBy('nama')->get();
   ```

2. **Add a method** in an existing controller, or a new controller in `app/Http/Controllers/`.

3. **Register a URL** in `routes/web.php` inside the `auth` group:

   ```php
   Route::get('/low-stock', 'ProductController@lowStock')->name('products.lowStock');
   ```

4. **Create a Blade file** e.g. `resources/views/products/low_stock.blade.php`.

   Loop:

   ```blade
   @foreach($products as $product)
       {{ $product->nama }} — qty {{ $product->qty }}
   @endforeach
   ```

5. **Add a sidebar link** in `resources/views/layouts/sidebar.blade.php` if users need to click it.

6. Reuse helpers if the job is ledger / payment / receipt / bill number. Do not duplicate that logic in the controller.

---

## 18. Blade (the HTML files)

File: `resources/views/products/index.blade.php`  
You write `{{ $product->nama }}` to print a value.

```blade
{{ $product->nama }}          {{-- print (escaped) --}}
{!! $html !!}                 {{-- print raw HTML (used in DataTables action buttons) --}}
@if(auth()->user()->role === 'admin')
    ...
@endif
@foreach($products as $product)
    ...
@endforeach
{{ route('products.index') }} {{-- URL by name from web.php --}}
{{ url('/sale_report') }}     {{-- URL by path --}}
```

---

## 19. Routes you will look at often

All defined in `routes/web.php`. After login (`middleware => auth`):

| URL | Meaning |
|---|---|
| `/products` | Stock |
| `/apiProducts` | Stock table JSON |
| `/customers` | Customers |
| `/apiCustomers` | Customers table JSON |
| `/ledger` | Ledger page |
| `/api/ledger` | Ledger table JSON |
| `/productsOut` | Admin sale orders (direct to `product_keluar`) |
| `/productsIn` | Purchases |
| `/pending-orders` | Admin: salesperson orders |
| `/my-sale-orders` | Staff: my sale orders |
| `/payments` | Payment accounts |
| `/payment-received` | Money received report |
| `/sale_report` | Sale report |
| `/categories` | Categories |

---

## 20. Rules so you do not break things

1. Product name is `nama`, price is `harga`. Category name is `name`.
2. Models are `App\Product`, not `App\Models\Product`.
3. Class `Product_Keluar` uses table `product_keluar`. Class `Product_Masuk` uses table `product_masuk`.
4. When stock goes **out**, decrease `products.qty`. When stock comes **in**, increase it. Look at existing store/approve methods before writing a new one.
5. A sale bill should match a ledger row with the same `bill_number`.
6. Staff ledger entries are locked to **today** and their own `salesman_id`.
7. Do not delete a customer who has ledger rows.
8. For salesperson ledger reports, always use `LedgerHelper::applySalespersonFilter` — do not invent a new filter.
9. For next bill number, use `BillNumberHelper::nextForUser`.
10. For receipt / WhatsApp text, change `ReceiptHelper` only.

---

## 21. Files to open while studying (in this order)

1. `app/Product.php` — smallest model, good start  
2. `app/Customer.php` — see `ledgers()` relationship  
3. `app/Ledger.php`  
4. `app/Http/Controllers/ProductController.php` — `index()`, `store()`, `apiProducts()`  
5. `app/Http/Controllers/CustomerController.php`  
6. `app/Helpers/LedgerHelper.php`  
7. `app/Http/Controllers/LedgerController.php`  
8. `app/Helpers/PaymentHelper.php` and `ReceiptHelper.php`  
9. `app/Http/Controllers/PendingOrderController.php` — full sale flow  
10. `routes/web.php`

When you want to change behaviour, find the controller method first, then see if a helper already does the job.
