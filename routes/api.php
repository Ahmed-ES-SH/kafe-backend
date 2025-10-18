<?php

use App\Http\Controllers\AboutController; // wait
use App\Http\Controllers\ArticleCategoryController; // wait
use App\Http\Controllers\ArticleCommentController; // wait
use App\Http\Controllers\ArticleController; // wait
use App\Http\Controllers\ArticleInteractionsController; // wait
use App\Http\Controllers\AuthController; // wait
use App\Http\Controllers\CategoryController; // wait
use App\Http\Controllers\ContactMessageController; // wait
use App\Http\Controllers\ConversationController; // wait
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CurrentRequestController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FooterLinkController; // wait
use App\Http\Controllers\MainPagesController;
use App\Http\Controllers\MemberController; // wait
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController; // wait
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlatformFeeController;
use App\Http\Controllers\PrivacyPolicyController; // wait
use App\Http\Controllers\ProjectInteractionController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ProviderProjectController;
use App\Http\Controllers\ProviderSkillController;
use App\Http\Controllers\QuestionAnswerController; // wait
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceReviewController;
use App\Http\Controllers\ServiceReviewReplyController;
use App\Http\Controllers\SocialAccountController; // wait
use App\Http\Controllers\SpaceremitPaymentController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TermsConditionController; // wait
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController; // wait
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WithdrawRequestController;
use App\Models\OrderAdditionalsDetaile;
use Illuminate\Support\Facades\Route;


//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
// ------------------------------
// start public Routes ----------
// ------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

Route::post('/send-verify-email', [UserController::class, 'sendVerifyEmail']);
Route::get('/verify-email/{id}', [UserController::class, 'verifyEmail']);



// ----------------------------------------
//  main pages Routes ----------------
// ----------------------------------------


Route::get('/main-pages/{id}', [MainPagesController::class, 'getSectionById']);
Route::get('/social-contact-info', [SocialAccountController::class, 'getAccounts']);


// ----------------------------------------
//  main Categories Routes ----------------
// ----------------------------------------

Route::get('/public-categories', [CategoryController::class, 'publicCategories']);
Route::get('/all-public-categories', [CategoryController::class, 'AllPublicCategories']);
Route::get('/categories', [CategoryController::class, 'index']);


// ----------------------------------------
//  sub Categories Routes -----------------
// ----------------------------------------

Route::get('/public-sub-categories', [SubCategoryController::class, 'publicSubCategories']);
Route::get('/all-public-sub-categories', [SubCategoryController::class, 'AllPublicSubCategories']);
Route::get('/sub-categories', [SubCategoryController::class, 'index']);



Route::get('/get-fee', [PlatformFeeController::class, 'show']);

// ----------------------------------------
//  Currencies  Routes --------------------
// ----------------------------------------


Route::get('/currencies', [CurrencyController::class, 'index']);


// SpaceremitPaymentController controller


Route::post('/payment/create', [SpaceremitPaymentController::class, 'initiateSpaceremitPayment']);
Route::post('/api/spaceremit/verify', [PaymentController::class, 'verifySpaceremitPayment']);
Route::post('/payment/callback', [SpaceremitPaymentController::class, 'spaceremitCallback'])->name('spaceremit.callback');




// ----------------------------------------
//  Articles Categories Routes ------------
// ----------------------------------------

Route::get('/public-article-categories', [ArticleCategoryController::class, 'publicCategories']);
Route::get('/article-categories', [ArticleCategoryController::class, 'index']);
Route::get('/all-article-categories', [ArticleCategoryController::class, 'allCategories']);




// ------------------------------------
//  Articles  Routes ------------
// ------------------------------------

Route::get('/top-ten-articles', [ArticleController::class, 'topTenArticlesByViews']);
Route::get('/public-articles', [ArticleController::class, 'getPublishedArticles']);
Route::get('/get-articles-by-category', [ArticleController::class, 'getArticlesByCategory']);
Route::get('/get-articles-by-tag', [ArticleController::class, 'getArticlesByTag']);
Route::get('/public-article/{id}', [ArticleController::class, 'publicArticle']);


// ------------------------------------
//  Articles  Routes ------------
// ------------------------------------


Route::get('/tags', [TagController::class, 'index']);
Route::get('/limit-tags', [TagController::class, 'getLimitTags']);

// ------------------------------------
//  Services  Routes ------------
// ------------------------------------


Route::get('/services', [ServiceController::class, 'publishedServices']);
Route::get('/can-view-service/{id}', [ServiceController::class, 'canViewService']);
Route::get('/active-services', [ServiceController::class, 'activeServices']);
Route::get('/search-results', [ServiceController::class, 'searchServicesAndOrders']);
Route::get('/provider-services', [ServiceController::class, 'ProviderServices']);
Route::get('/services/{serviceId}', [ServiceController::class, 'show']);
Route::get('/keywords', [ServiceController::class, 'allKeywords']);
Route::get('/technologies', [ServiceController::class, 'allTechnologies']);






// ----------------------------------------
//  orders  Routes --------------------
// ----------------------------------------

Route::get('/public-orders', [OrderController::class, 'publicOrders']);
Route::get('/orders/{orderId}', [OrderController::class, 'show']);



// ----------------------------------------
//  Proposal  Routes ----------------------
// ----------------------------------------

Route::get('/proposals', [ProposalController::class, 'index']);

// ------------------------------------
//  Privacy Policy  Routes ------------
// ------------------------------------

Route::get('/users-points', [PrivacyPolicyController::class, 'index']);



// --------------------------------
//  TermsCondition Routes ------
// --------------------------------


Route::get('/users-terms', [TermsConditionController::class, 'index']);


// -------------------------
//  About Details Routes ---
// -------------------------

Route::get('/details', [AboutController::class, 'index']);




// -------------------------
//  Auth Routes ------------
// -------------------------

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [UserController::class, 'store']);
Route::post('/send-otp', [AuthController::class, 'sendOTP']);
Route::post('/verify-otp', [AuthController::class, 'verifyOTP']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);



// -------------------------
//  google Routes ----------
// -------------------------

Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);



// ---------------------------------
// Contact  Messages Routes --------
// ---------------------------------

Route::post('/add-contact-message', [ContactMessageController::class, 'store']);

// ----------------------------------------
//  Questions Answers Routes --------------
// ----------------------------------------

Route::get('/approvedQuestions', [QuestionAnswerController::class, 'approvedQuestions']);



// ----------------------------------------
// Subscribe to the newsletter ------------
// ----------------------------------------

Route::post('/subscribe', [MemberController::class, 'subscribe']);

// ----------------------------------------
// payment routes ------------
// ----------------------------------------

Route::post('/pay', [PaymentController::class, 'pay']);
Route::get('/payment/callback',  [PaymentController::class, 'handleCallback'])->name('payment.callback');

Route::post('/pay-for-order', [PaymentController::class, 'payForOrder']);
Route::get('/payment/callback-for-order',  [PaymentController::class, 'handleCallbackForOrder'])->name('payment.callbackForOrder');


Route::post('/pay-for-contact', [PaymentController::class, 'payForContact']);
Route::get('/payment/callback-for-contact',  [PaymentController::class, 'handleCallbackForContact'])->name('payment.CallbackForContact');


Route::get('/get-payment-status', [PaymentController::class, 'status']);

// ----------------------------------------------
//  provider Projects  Routes -------------------
// ----------------------------------------------

Route::get('/get-provider-project', [ProviderProjectController::class, 'show']);
Route::get('/provider-projects', [ProviderProjectController::class, 'providerProjects']);
Route::get('/provider-profile', [UserController::class, 'getProviderProfile']);



Route::get('/service-reviews', [ServiceReviewController::class, 'getServiceReviews']);
Route::get('/get-reviews', [ServiceReviewController::class, 'getProviderReviews']);

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
// ------------------------------
// End public Routes ------------
// ------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------





//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
// -----------------------------------------
//  Start Protected Auth Routes ------------
// -----------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


Route::middleware(['auth:sanctum'])->group(function () {

    // -------------------------
    //  Current-user Routes ----
    // -------------------------

    Route::controller(AuthController::class)->group(function () {
        Route::get('/current-user', 'getCurrentUser');
        Route::post('/logout', 'logout');
    });


    // -------------------------
    //  wallet-user Routes -----
    // -------------------------


    Route::get('/wallet', [WalletController::class, 'show']);
    Route::post('/wallet/deposit', [WalletController::class, 'deposit']);
    Route::post('/wallet/add-pending', [WalletController::class, 'addPending']);
    Route::post('/wallet/release-pending', [WalletController::class, 'releasePending']);
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);
    Route::get('/user-transactions', [TransactionController::class, 'getUserTransactions']);


    // -------------------------
    //  Auth  users Routes -----
    // -------------------------

    Route::controller(UserController::class)->group(function () {
        Route::get('/user/{id}', 'show');
        Route::post('/update-user/{id}', 'update');
        Route::post('/check-password-user/{id}', 'checkPassword');
    });



    // -----------------------------
    //  Notifications   Routes -----
    // -----------------------------

    Route::controller(NotificationController::class)->group(function () {
        Route::post('/send-notification', 'sendNotification');
        Route::post('/send-multiple-notification', 'sendMultipleNotification');
        Route::get('/notifications/{id}', 'getNotificationsForUser');
        Route::get('/last-ten-notifications/{id}', 'getLastTenNotifications');
        Route::post('/make-notifications-readed/{id}', 'makeAllNotificationsAsRead');
    });


    // ------------------------------------------
    //  Article Interactions Routes -------------
    // ------------------------------------------

    Route::post('/add-article-interaction', [ArticleInteractionsController::class, 'addInterAction']);
    Route::post('/update-article-interaction', [ArticleInteractionsController::class, 'updateInteraction']);
    Route::delete('/cancel-article-interaction', [ArticleInteractionsController::class, 'removeInteraction']);


    // ------------------------------------------
    //  Article Comments Routes -----------------
    // ------------------------------------------

    Route::controller(ArticleCommentController::class)->group(function () {
        Route::post('/add-comment', 'store');
        Route::post('/update-comment/{id}', 'updateComment');
        Route::post('/like-comment/{id}', 'likeComment');
        Route::post('/unlike-comment/{id}', 'unlikeComment');
    });


    // ------------------------------------------
    //  Conversations  Routes -------------------
    // ------------------------------------------

    Route::controller(ConversationController::class)->group(function () {
        Route::post('/start-conversation',  'StoreConversation');
        Route::get('/conversation/show',  'getConversation');
        Route::post('/active-conversation', 'setActiveConversation');
        Route::post('/clear-active-conversation', 'clearActiveConversation');
        Route::get('/user/{id}/conversations',  'getUserConversations');
        Route::post('/conversations/{conversationId}/block',  'blockUser');
        Route::delete('/conversations/{conversationId}/unblock',  'unblockUser');
    });




    // ------------------------------------------
    //  Messages  Routes ------------------------
    // ------------------------------------------

    Route::controller(MessageController::class)->group(function () {
        Route::post('/send-message', 'store');
        Route::delete('/messages/{messageId}',  'destroy');
        Route::post('/conversation/mark-as-read',  'markAsRead');
    });

    // ------------------------------------------
    //  Services  Routes ------------------------
    // ------------------------------------------

    Route::post('/add-service', [ServiceController::class, 'store']);
    Route::post('/update-service/{serviceId}', [ServiceController::class, 'update']);


    // ------------------------------------------
    //  Provider Skills  Routes -----------------
    // ------------------------------------------

    Route::controller(ProviderSkillController::class)->group(function () {
        Route::post('/add-skill', 'store');
        Route::delete('/delete-skill', 'destroy');
    });


    // ------------------------------------------
    //  orders  Routes --------------------------
    // ------------------------------------------

    Route::controller(OrderController::class)->group(function () {
        Route::get('/account-orders', 'accountOrders');
        Route::post('/add-order', 'store');
        Route::post('/update-order/{orderId}', 'update');
        Route::post('/close-order', 'CloseOrder');
        Route::delete('/orders/{orderId}', 'destroy');
    });


    // ------------------------------------------
    //  Order Additionals Detailes  Routes ------
    // ------------------------------------------


    Route::controller(OrderAdditionalsDetaile::class)->group(function () {
        Route::get('/order-additionals', 'index');
        Route::post('/add-order-additional', 'store');
        Route::get('/get-order-additional', 'show');
        Route::post('/update-order-additional', 'update');
        Route::delete('/delete-order-additional', 'destroy');
    });

    // ----------------------------------------
    //  Proposal  Routes ----------------------
    // ----------------------------------------


    Route::post('/add-proposal', [ProposalController::class, 'store']);
    Route::get('/get-provider-proposals', [ProposalController::class, 'ProviderProposal']);
    Route::get('/proposal/{proposalId}', [ProposalController::class, 'show']);
    Route::post('/update-proposal/{proposalId}', [ProposalController::class, 'update']);
    Route::delete('/proposals/{proposalId}', [ProposalController::class, 'destroy']);


    // ----------------------------------------------
    //  review & reply  Routes ----------------------
    // ----------------------------------------------

    Route::post('/add-review', [ServiceReviewController::class, 'store']);
    Route::post('/add-reply', [ServiceReviewReplyController::class, 'store']);


    // ----------------------------------------------
    //  Provider Projects  Routes -------------------
    // ----------------------------------------------

    Route::controller(ProviderProjectController::class)->group(function () {
        Route::post('/add-project', 'store');
        Route::post('/update-project', 'update');
        Route::delete('/delete-project', 'destroy');
    });

    // --------------------------------------
    //  Favorites  Routes -------------------
    // --------------------------------------

    Route::controller(FavoriteController::class)->group(function () {
        Route::get('/favorite-items', 'index');
        Route::post('/add-favorite', 'store');
        Route::get('/check-favorite', 'checkFavorite');
        Route::delete('/delete-favorite', 'destroy');
    });



    // --------------------------------------
    //  Project Interactions  Routes --------
    // --------------------------------------

    Route::controller(ProjectInteractionController::class)->group(function () {
        Route::post('/project-interaction', 'store');
        Route::delete('/project-interactions', 'destroy');
        Route::post('/project-interactions/check', 'checkInteraction');
    });


    Route::get('/get-current-requests/{id}', [CurrentRequestController::class, 'getCurrentRequests']);
});

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
// -----------------------------------------
//  End Protected Auth Routes ------------
// -----------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------





// -----------------------------
// Current Requests Routes -----
// -----------------------------


Route::get('/current-requests', [CurrentRequestController::class, 'index']);

Route::get('/show-current-request/{id}', [CurrentRequestController::class, 'show']);






//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
// -------------------------------
// start  Admin  Routes ----------
// -------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


// Route::middleware(['auth:sanctum', 'checkAdmin'])->group(function () {

// -------------------------
// main pages Routes -------
// -------------------------

Route::controller(MainPagesController::class)->group(function () {
    Route::post('/update-main-pages/{id}', 'updateSectionById');
});


// -------------------------
// platform Fee Routes -----
// -------------------------

Route::controller(PlatformFeeController::class)->group(function () {
    Route::post('/update-fee', 'update');
});






// -------------------------------------
// users & providers Routes ------------
// -------------------------------------

Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index');
    Route::get('/providers', 'getProvidersServices');
    Route::get('/provider-details/{userId}', 'showProviderDetails');
    Route::get('/provider-services/{userId}', 'getUserServices');
    Route::get('/users-ids', 'getUsersIds');
    Route::get('/providers-ids', 'getProvidersIds');
    Route::get('/users-count', 'getUsersCount');
    Route::post('/search-for-user-by-name', 'searchForUsersByName');
    Route::post('/search-for-provider-by-name', 'searchForProvidersByName');
    Route::delete('/delete-user/{id}', 'destroy');
});


// -------------------------------------
// WithdrawRequest Routes --------------
// -------------------------------------

Route::get('/withdraw-requests', [WithdrawRequestController::class, 'index']);
Route::get('/search-withdraw-requests', [WithdrawRequestController::class, 'search']);
Route::post('/update-withdraw-request/{id}', [WithdrawRequestController::class, 'update']);
Route::delete('/delete-withdraw-request/{id}', [WithdrawRequestController::class, 'destroy']);
Route::get('/withdraw-requests/{id}', [WithdrawRequestController::class, 'show']);


// -------------------------------------
// wallet Routes --------------
// -------------------------------------

Route::get('/get-wallets', [WalletController::class, 'index']);
Route::post('/search-wallets', [WalletController::class, 'search']);
Route::get('/totals-wallets', [WalletController::class, 'totals']);


// -------------------------------------------
// keywords + Technologies Routes ------------
// -------------------------------------------

Route::post('/add-keyword', [ServiceController::class, 'addKeyword']);
Route::post('/update-keyword/{id}', [ServiceController::class, 'updateKeyword']);
Route::delete('/delete-keyword/{id}', [ServiceController::class, 'destroykeyword']);
Route::post('/add-technologie', [ServiceController::class, 'addTechnologie']);
Route::post('/update-technologie/{id}', [ServiceController::class, 'updateTechnologie']);
Route::delete('/delete-technologie/{id}', [ServiceController::class, 'destroyTechnologie']);


// ---------------------------------------
// main Categories Routes ------------
// ---------------------------------------

Route::controller(CategoryController::class)->group(function () {
    Route::post('/add-category', 'store');
    Route::post('/categories/search', 'search');
    Route::get('/categories-by-state', 'activeCategories');
    Route::get('/category/{id}', 'show');
    Route::post('/update-category/{id}', 'update');
    Route::post('/update-category-state/{id}', 'updateState');
    Route::delete('/delete-category/{id}', 'destroy');
});


// ---------------------------------------
// sub Categories Routes ------------
// ---------------------------------------


Route::controller(SubCategoryController::class)->group(function () {
    Route::post('/add-sub-category', 'store');
    Route::get('/sub-categories-by-parent', 'subCategoriesByParent');
    Route::post('/sub-categories/search', 'search');
    Route::get('/sub-categories-by-state', 'activeSubCategories');
    Route::get('/sub-category/{id}', 'show');
    Route::post('/update-sub-category/{id}', 'update');
    Route::post('/update-sub-category-state/{id}', 'updateState');
    Route::delete('/delete-sub-category/{id}', 'destroy');
});


// ---------------------------------------
// Articles Categories Routes ------------
// ---------------------------------------

Route::controller(ArticleCategoryController::class)->group(function () {
    Route::post('/add-article-category', 'store');
    Route::get('/article-category/{id}', 'show');
    Route::post('/update-article-category/{id}', 'update');
    Route::delete('/delete-article-category/{id}', 'destroy');
    Route::post('/article-categories/search', 'search');
});


// ---------------------------------------
// Articles  Routes ----------------------
// ---------------------------------------

Route::controller(ArticleController::class)->group(function () {
    Route::get('/articles', 'index');
    Route::get('/articles-by-status/{status}', 'getArticlesByStatus');
    Route::post('/get-articles-by-search', 'getArticlesBySearch');
    Route::post('/add-article', 'store');
    Route::get('/article/{id}', 'show');
    Route::post('/update-article/{id}', 'update');
    Route::post('/delete-article/{id}', 'destroy');
});



// ---------------------------------------
// Services  Routes ----------------------
// ---------------------------------------

Route::controller(ServiceController::class)->group(function () {
    Route::get('/dashboard/services', 'index');
    Route::post('/dashboard/update-service/{serviceId}', 'updateStatus');
    Route::post('/dashboard/unify-fees', 'unifyFees');
    Route::delete('/dashboard/services/{serviceId}', 'destroy');
});


// ---------------------------------------
// orders  Routes ------------------------
// ---------------------------------------

Route::controller(OrderController::class)->group(function () {
    Route::get('/dashboard/orders', 'index');
    Route::post('/dashboard/update-order/{orderId}', 'updateStatus');
});


// ---------------------------------------
// Currencies  Routes --------------------
// ---------------------------------------

Route::controller(CurrencyController::class)->group(function () {
    Route::post('/dashboard/add-currency', 'store');
    Route::get('/dashboard/currencies/{currencyId}', 'show');
    Route::post('/dashboard/update-currency/{currencyId}', 'update');
    Route::delete('/dashboard/currencies/{currencyId}', 'destroy');
});


// ---------------------------------
// Contact  Messages Routes --------
// ---------------------------------

Route::controller(ContactMessageController::class)->group(function () {
    Route::get('/contact-messages', 'index');
    Route::get('/contact-message/{id}', 'show');
    Route::post('/update-contact-message/{id}', 'update');
    Route::delete('/contact-message/{id}', 'destroy');
});


// ---------------------------------
// Questions Answers Routes --------
// ---------------------------------

Route::controller(QuestionAnswerController::class)->group(function () {
    Route::get('/all-faqs', 'index');
    Route::post('/add-faq', 'store');
    Route::get('/get-faq/{id}', 'show');
    Route::post('/update-faq/{id}', 'update');
    Route::delete('/delete-faq/{id}', 'destroy');
});

// ---------------------------------
// Footer  Links Routes ------------
// ---------------------------------


Route::controller(FooterLinkController::class)->group(function () {
    Route::get('/all-lists', 'getLinksByList');
    Route::post('/add-link', 'store');
    Route::get('/get-link/{id}', 'show');
    Route::post('/update-link/{id}', 'update');
    Route::delete('/delete-link/{id}', 'destroy');
});


// ---------------------------------
// privacy policy Routes -----------
// ---------------------------------


Route::controller(PrivacyPolicyController::class)->group(function () {
    Route::post('/add-user-point', 'store');
    Route::post('/update-user-point/{id}', 'update');
    Route::delete('/user-point/{id}', 'destroy');
});



// --------------------------------
//  TermsCondition Routes ------
// --------------------------------

Route::controller(TermsConditionController::class)->group(function () {
    Route::post('/add-user-term', 'store');
    Route::post('/update-user-term/{id}', 'update');
    Route::delete('/user-term/{id}', 'destroy');
});




// --------------------------------
//  Social Contact Info Routes ----
// --------------------------------


Route::controller(SocialAccountController::class)->group(function () {

    Route::post('/update-social-contact-info', 'update');
});




// -------------------------
//  News Letter Routes -----
// -------------------------

Route::controller(MemberController::class)->group(function () {
    Route::get('/members',  'index');
    Route::post('/members-by-email/{searchContent}',  'getMembersByEmail');
    Route::get('/get-members-ids',  'getMembersIds');
    Route::post('/send-newsletter',  'sendNewsletter');
    Route::delete('/unsubscribe/{id}',  'unsubscribe');
});



// -------------------------
//  About Details Routes --
// -------------------------

Route::post('/update-details', [AboutController::class, 'update']);
Route::post('/details', [AboutController::class, 'index']);

// ----------------------------------------------
//  provider Projects  Routes -------------------
// ----------------------------------------------

Route::get('/all-providers-projects', [ProviderProjectController::class, 'index']);
// });




//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
// -------------------------------
// End  Admin  Routes ----------
// -------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
