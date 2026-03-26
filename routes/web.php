<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

Route::get("/", [ProductController::class , "welcome"])->name("welcome");
Route::get("/welcome-simple", [ProductController::class , "welcomeSimple"])->name("welcome.simple");



// Custom auth routes with better control
Route::get("login", [LoginController::class , "showLoginForm"])->name("login");
Route::post("login", [LoginController::class , "login"]);
Route::match (["get", "post"], "logout", [LoginController::class , "logout"])
    ->name("logout")
    ->middleware(["auth", "security:logout"]);

Route::get("register", [
    RegisterController::class ,
    "showRegistrationForm",
])->name("register");
Route::post("register", [RegisterController::class , "register"]);

Route::get("password/reset", [
    ForgotPasswordController::class ,
    "showLinkRequestForm",
])->name("password.request");
Route::post("password/email", [
    ForgotPasswordController::class ,
    "sendResetLinkEmail",
])->name("password.email");
Route::get("password/reset/{token}", [
    ResetPasswordController::class ,
    "showResetForm",
])->name("password.reset");
Route::post("password/reset", [ResetPasswordController::class , "reset"])->name(
    "password.update",
);
Route::get("password/confirm", [
    ConfirmPasswordController::class ,
    "showConfirmForm",
])->name("password.confirm");
Route::post("password/confirm", [ConfirmPasswordController::class , "confirm"]);

Route::middleware(["auth", "security:auth"])->group(function () {
    Route::get("/home", [HomeController::class , "index"])->name("home");
    Route::get("/cart", [CartController::class , "index"])->name("cart");

    // Checkout Routes
    Route::get("/checkout", [\App\Http\Controllers\CheckoutController::class , "index"])->name("checkout");
    Route::post("/checkout/process", [\App\Http\Controllers\CheckoutController::class , "process"])->name("checkout.process");
    Route::get("/checkout/stripe/success", [\App\Http\Controllers\CheckoutController::class, "stripeSuccess"])->name("checkout.stripe.success");
    Route::get("/checkout/stripe/cancel", [\App\Http\Controllers\CheckoutController::class, "stripeCancel"])->name("checkout.stripe.cancel");
    Route::get("/order/{order}/receipt", [\App\Http\Controllers\CheckoutController::class , "receipt"])->name("order.receipt");
    Route::get("/order/{order}/ticket", [\App\Http\Controllers\CheckoutController::class , "ticket"])->name("order.ticket");

    // Rutas de Compras
    Route::get("/mis-compras", [OrderController::class , "index"])->name("orders.index");

    // Rutas de productos
    Route::resource("products", ProductController::class)->except([
        "show",
        "update",
    ]);
    Route::get("productos", [ProductController::class , "index"])->name(
        "productos.index",
    );
    Route::get("productos/agregar", [ProductController::class , "create"])->name(
        "productos.create",
    );
    Route::get("products/data", [ProductController::class , "dataTable"])->name(
        "products.data",
    );
    Route::get("products/{product}/download-image", [
        ProductController::class ,
        "downloadImage",
    ])->name("products.download-image");

    // Rutas de empresas
    Route::resource('companies', CompanyController::class)->except(['show', 'update']);
    Route::get('companies/data', [CompanyController::class , 'dataTable'])->name('companies.data');

    // Rutas de usuarios (Solo Admin)
    Route::middleware(["role:admin"])->group(function () {
            Route::get("admin/compras", [OrderController::class, "adminIndex"])->name("admin.orders.index");
            Route::resource("users", UserController::class)->except([
                "show",
                "update",
            ]);
            Route::get("users/data", [UserController::class , "dataTable"])->name(
                "users.data",
            );
            Route::get("users/{user}/download-avatar", [
                UserController::class ,
                "downloadAvatar",
            ])->name("users.download-avatar");
        }
        );
    });
