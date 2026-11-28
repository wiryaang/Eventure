
<?php

return [
    'home' => [
        'HomeController',
        'index'
    ],

    'register' => [
        'AuthController',
        'showRegister'
    ],

    'register_submit' => [
        'AuthController',
        'register'
    ],

    'login' => [
        'AuthController',
        'showLogin'
    ],

    'login_submit' => [
        'AuthController',
        'login'
    ],

    'logout' => [
        'AuthController',
        'logout'
    ],

    'events' => [
        'EventController',
        'index'
    ],

    'event_create' => [
        'EventController',
        'create'
    ],

    'event_store' => [
        'EventController',
        'store'
    ],
    'event_edit' => [
    'EventController',
    'edit'
],

'event_update' => [
    'EventController',
    'update'
],

'event_delete' => [
    'EventController',
    'delete'
],

    'tickets' => [
        'TicketController',
        'index'
    ],

    'ticket_store' => [
        'TicketController',
        'store'
    ],

    'book' => [
        'BookingController',
        'show'
    ],

    'booking_store' => [
        'BookingController',
        'store'
    ],

    'my_bookings' => [
        'BookingController',
        'myBookings'
    ],
    'payment' => ['PaymentController', 'show'],
'payment_store' => ['PaymentController', 'store'],
'recommendations' => ['RecommendationController', 'index'],
'interests' => ['UserInterestController', 'index'],
'interests_store' => ['UserInterestController', 'store'],
'analytics' => ['AnalyticsController', 'index']
];

?>
