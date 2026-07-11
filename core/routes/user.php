<?php

use Illuminate\Support\Facades\Route;

Route::namespace('User\Auth')->name('user.')->middleware('guest')->group(function () {
    
    Route::controller('LoginController')->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');
        Route::get('logout', 'logout')->middleware('auth')->withoutMiddleware('guest')->name('logout');
    }); 
    
    Route::controller('RegisterController')->middleware(['guest'])->group(function () {
        Route::get('register', 'showRegistrationForm')->name('register');
        Route::post('register', 'register');
        Route::post('check-user', 'checkUser')->name('checkUser')->withoutMiddleware('guest');
    });
 
    Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function () {
        Route::get('reset', 'showLinkRequestForm')->name('request');
        Route::post('email', 'sendResetCodeEmail')->name('email');
        Route::get('code-verify', 'codeVerify')->name('code.verify');
        Route::post('verify-code', 'verifyCode')->name('verify.code');
    });

    Route::controller('ResetPasswordController')->group(function () {
        Route::post('password/reset', 'reset')->name('password.update');
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
    });
});

Route::middleware('auth')->name('user.')->group(function () {
 
    Route::get('user-data', 'User\UserController@userData')->name('data');
    Route::post('user-data-submit', 'User\UserController@userDataSubmit')->name('data.submit');

    //authorization
    Route::middleware('registration.complete')->namespace('User')->controller('AuthorizationController')->group(function () {
        Route::get('authorization', 'authorizeForm')->name('authorization');
        Route::get('resend-verify/{type}', 'sendVerifyCode')->name('send.verify.code');
        Route::post('verify-email', 'emailVerification')->name('verify.email');
        Route::post('verify-mobile', 'mobileVerification')->name('verify.mobile');
        Route::post('verify-g2fa', 'g2faVerification')->name('2fa.verify');
    });

    Route::middleware(['check.status', 'registration.complete'])->group(function () {

        Route::namespace('User')->group(function () {

            Route::controller('UserController')->group(function () {
                Route::post('/check-referral-username', 'checkReferralUsername')->name('check.referral.username');
                Route::post('/check-username', 'checkUsername')->name('check.username');
                
                Route::get('dashboard', 'home')->name('home');
                Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');

                //2FA
                Route::get('twofactor', 'show2faForm')->name('twofactor');
                Route::post('twofactor/enable', 'create2fa')->name('twofactor.enable');
                Route::post('twofactor/disable', 'disable2fa')->name('twofactor.disable');

                //KYC
                Route::get('kyc-form', 'kycForm')->name('kyc.form');
                Route::get('kyc-data', 'kycData')->name('kyc.data');
                Route::post('kyc-submit', 'kycSubmit')->name('kyc.submit');

                //Report
                Route::any('deposit/history', 'depositHistory')->name('deposit.history');
                Route::get('transactions', 'transactions')->name('transactions');

                //Balance Transfer
                //Route::get('transfer', 'indexTransfer')->name('balance.transfer');
                //Route::post('transfer', 'balanceTransfer')->name('balance.transfer');

                Route::post('search-user', 'searchUser')->name('search.user');


                Route::post('add-device-token', 'addDeviceToken')->name('add.device.token');


                //Orders
                //Route::get('orders', 'orders')->name('orders');

                //product
                Route::get('/products/{catId?}', 'products')->name('products');
                Route::get('/product/{id}/{slug}', 'productDetails')->name('product.details');

                //purchase
                Route::post('purchase', 'purchase')->name('purchase');
            });
            Route::controller('AwardController')->name('awards.')->group(function () {
                 // Awards Dashboard             
                Route::get('/awards', 'dashboard')->name('dashboard');  
                // Achievements Page
                Route::get('/awards/achievements',  'achievements')->name('achievements');         
                // Progress Page
                Route::get('/awards/progress', 'progress')->name('progress');
            });
            
            Route::controller('BtransferController')->prefix('btransfer')->name('btransfer.')->group(function () {

                Route::get('/', 'index')->name('index');
                Route::post('/verify-user',  'verifyUser')->name('verify.user');
                Route::post('/process', 'processTransfer')->name('process');
                Route::get('/history', 'transferHistory')->name('history');
                 Route::get('/transfer/{id}/details', 'getTransferDetails')->name('transfer.details');

            }); 

            // Order routes
            Route::controller('OrderController')->group(function () {
                
                Route::get('/checkout', 'checkout')->name('checkout');
                Route::post('/process-payment', 'processPayment')->name('process.payment');
                Route::get('/orders', 'index')->name('orders.index');
                Route::get('/orders/{order}',  'show')->name('orders.show');

            }); 

             // Cart routes
            Route::controller('CartController')->group(function (){
                Route::get('/cart', 'index')->name('cart.index');
                Route::post('/cart/add/{product}', 'addToCart')->name('cart.add');
                Route::put('/cart/update/{cartItem}',  'updateCart')->name('cart.update');
                Route::delete('/cart/remove/{cartItem}', 'removeFromCart')->name('cart.remove');
            });

          
            // Stockist routes
            Route::controller('StockistController')->group(function (){
                Route::get('/redeem', 'redeemForm')->name('redeem.form');
                Route::post('/redeem', 'redeemProduct')->name('redeem.product');
              
                
                Route::get('/find-stockist', 'findStockist')->name('stockist.find');
                Route::post('/search-stockists',  'searchStockists')->name('stockist.search');

                Route::get('/redeem', 'redeemForm')->name('stockist.redeem.form');

                

            });

           

            // Stockist dashboard routes (protected by auth and stockist middleware)
            Route::controller('StockistController')->middleware(['stockist'])->prefix('stockist')->name('stockist.')->group(function () {
                //stockist profile
                Route::get('/profile',  'profile')->name('profile');
                Route::post('/profile/basic-info', 'updateBasicInfo')->name('profile.basic-info');
                Route::post('/profile/location', 'updateLocation')->name('profile.location');
                Route::post('/profile/opening-hours', 'updateOpeningHours')->name('profile.opening-hours');
                Route::post('/profile/services', 'updateServices')->name('profile.services');
                Route::get('/profile/data', 'getProfileData')->name('profile.data');

                   // Setup route (no stockist middleware)
                Route::get('/setup', 'setup')->name('setup');
                Route::post('/setup', 'storeSetup')->name('setup.store');
                
                 Route::get('/', 'index')->name('index');
                Route::post('purchaseDone', 'purchaseDone')->name('purchaseDone');
                Route::post('check-code', 'checkCode')->name('checkCode');

                 Route::post('restock', 'restockGoods')->name('restock');



                Route::get('/dashboard', 'dashboard')->name('dashboard');

                Route::post('/verify-invoice', 'verifyInvoice')->name('verify.invoice');
                
                Route::post('/process-redemption', 'processRedemption')->name('process.redemption');
                Route::get('/history', 'redemptionHistory')->name('history'); 
            });


           
    
            // Product Catalog & Cart

            Route::controller('StockistInventoryController')->middleware(['stockist'])->prefix('stockist')->name('stockist.')->group(function () {

                 Route::get('/inventory',  'dashboard')->name('inventory.dashboard');
                Route::get('/inventory/catalog',  'productsCatalog')->name('inventory.catalog');
                Route::post('/inventory/cart/add', 'addToCart')->name('inventory.cart.add');
                Route::post('/inventory/cart/update', 'updateCart')->name('inventory.cart.update');
                Route::get('/inventory/cart', 'getCart')->name('inventory.cart.get');
                
                // Checkout & Orders
                Route::get('/inventory/checkout', 'checkout')->name('inventory.checkout');
                Route::post('/inventory/order/place', 'placeOrder')->name('inventory.order.place');
                Route::get('/inventory/orders', 'orderHistory')->name('inventory.orders');
                Route::get('/inventory/orders/{order}', 'orderDetails')->name('inventory.order.details');
                
                // Inventory Management
                Route::post('/inventory/levels/update', 'updateInventoryLevels')->name('inventory.levels.update');
            });
 
                        

            // Royalty wallet (read-only view for users who are royalty members)
            Route::controller('RoyaltyController')->prefix('royalty')->name('royalty.')->group(function () {
                Route::get('/wallet', 'wallet')->name('wallet');
            });

            //Profile setting
            Route::controller('ProfileController')->group(function () {
                Route::get('profile-setting', 'profile')->name('profile.setting');
                Route::post('profile-setting', 'submitProfile');
                Route::get('change-password', 'changePassword')->name('change.password');
                Route::post('change-password', 'submitPassword');
            });

            Route::controller('RegisterUserController')->group(function () {
                 Route::get('add-user/{id?}/{indics?}', 'showUserForm')->name('showUserForm');
                
                
                Route::get('add-user1/', 'showUserForm1')->name('showUserForm1');
                
                Route::post('submituserform1/', 'submitUserForm1')->name('submitUserForm1');
                 Route::post('submituserform/', 'submitUserForm')->name('submitUserForm');
                 
                Route::post('/check/referral', 'checkUsername')->name('check.referral');
                Route::post('/check/placements', 'checkPlacementUser')->name('check.placements');
                Route::post('/check/sponsor', 'checkSponsorUser')->name('check.sponsor');
                
                
            });

            // Transfer 
            Route::controller('TransferController')->prefix('transfer')->name('transfer')->group(function (){

                Route::get('/transfer', 'index')->name('.index');
                Route::post('/transfer', 'transfer')->name('.execute');
                Route::post('/transfer1', 'transfer1')->name('.execute1');
                // Route::post('/transfer-all', 'transferAll')->name('.all');
                // Route::post('/transfer-all-bonuses', 'transferAllBonuses')->name('.all-bonuses');

            });

            Route::controller('BonusTransferController')->prefix('bonus')->name('bonus')->group(function (){

                Route::get('/transfer',  'showTransferForm')->name('.transfer');
                Route::post('/transfer', 'transferBonus')->name('.transfer.submit');
                Route::get('/purchase-status',  'getPurchaseStatus')->name('.purchase-status');


            });

            
            
            // Withdraw
            Route::controller('WithdrawController')->prefix('withdraw')->name('withdraw')->group(function () {
                Route::middleware('kyc')->group(function () {
                    Route::get('/', 'withdrawMoney')->name('.index');
                    Route::post('/', 'withdrawStore')->name('.money');
                    Route::get('preview', 'withdrawPreview')->name('.preview');
                    Route::post('preview', 'withdrawSubmit')->name('.submit');
                });
                Route::get('history', 'withdrawLog')->name('.history');
            });



            

            //Plan
            Route::controller('PlanController')->prefix('plan')->name('plan.')->group(function () {
                Route::get('/', 'planIndex')->name('index');
                Route::post('/', 'planStore')->name('purchase');
            });
            Route::controller('PlanController')->group(function () {
                Route::get('bv-log', 'bvlog')->name('bv.log');
                Route::get('pv-log', 'pvlog')->name('pv.log');

                Route::get('my-tree', 'myTree')->name('my.tree');
                Route::get('referrals', 'myRefLog')->name('my.ref');
                Route::get('binary-summary', 'binarySummary')->name('binary.summery');
                Route::get('binary-list', 'binaryList')->name('binary.list');
                Route::get('tree/{user}', 'otherTree')->name('other.tree');
                Route::get('tree/search', 'otherTree')->name('other.tree.search');
            });
        });

        // Payment
        Route::prefix('deposit')->name('deposit.')->controller('Gateway\PaymentController')->group(function () {
            Route::any('/', 'deposit')->name('index');
            Route::post('insert', 'depositInsert')->name('insert');
            Route::get('confirm', 'depositConfirm')->name('confirm');
            Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
            Route::post('manual', 'manualDepositUpdate')->name('manual.update');
        });
    });
});
