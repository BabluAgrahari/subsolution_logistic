<?php



return [



  'perPage' => 10,



  'state' => [

    'Arunachal Pradesh',

    'Assam',

    'Andhra Pradesh',

    'Bihar',

    'Chhattisgarh',

    'Goa',

    'Gujarat',

    'Haryana',

    'Himachal Pradesh',

    'Jammu and Kashmir',

    'Jharkhand',

    'Karnataka',

    'Kerala',

    'Madhya Pradesh',

    'Maharashtra',

    'Manipur',

    'Meghalaya',

    'Mizoram',

    'Nagaland',

    'Odisha',

    'Punjab',

    'Rajasthan',

    'Sikkim',

    'Tamil Nadu',

    'Telangana',

    'Tripura',

    'Uttar Pradesh',

    'Uttarakhand',

    'West Bengal',

    'Andaman and Nicobar Islands',

    'Chandigarh',

    'Dadra and Nagar Haveli',

    'Daman and Diu',

    'Lakshadweep',

    'National Capital Territory of Delhi',

    'Puducherry',

    'Delhi'

  ],



  'b2bStatus' => [

    'pending'   => 'pending',

    'delivered' => 'delivered',

    'shipped'   => 'shipped',

    'cancelled' => 'cancelled',

    'failed'    => 'failed',

    'rto'       => 'rto',

    'ofd'       => 'ofd',

    'draft'     => 'draft',

    'picked_up' => 'picked_up'

  ],



  'b2cStatus' => [

    'pending'    => 'pending',

    'ndr'        => 'ndr',

    'in_transit' => 'in_transit',

    'success'             => 'accepted',

    'manifest'            => 'shipped',

    'manifested'          => 'shipped',

    'scheduled'           => 'shipped',

    'picked_up'           => 'picked_up',

    'pickup_assigned'     => 'picked_up',

    'ofp'                 => 'picked_up',

    'in_scan_at_facility' => 'shipped',

    'departed'            => 'picked_up',

    'arrived'             => 'shipped',

    'bagged'              => 'picked_up',

    'collected'           => 'picked_up',

    'booked'              => 'shipped',

    'dispatched' => 'ofd',

    'delivered'  => 'delivered',

    'cancelled'  => 'cancelled',

    'rto'        => 'rto',

    'dto'        => 'rto',

    'rto_locked' => 'rto',

    'rto_return_to_shipper' => 'rto',

    'rto_delivered' => 'rto_delivered',

    'ofd'           => 'ofd',

    'fail'          => 'cancelled',

    'failed'        => 'cancelled',

    'draft'         => 'cancelled',

    'not_picked'    => 'not_picked',

    'un_delivered'  => 'un_delivered',

    'pickup_un-assigned'    => 'other',

    'pickup_failed'         => 'other',

    'reached_at_DC'         => 'other',

    'delivered_self_pickup' => 'other',

    'delivered_partially'   => 'other',

    'no_info'               => 'other',

    'redirection'           => 'other',

    'de_bagged'             => "other",

    'shipment_lost'         => "other",

    'damaged'               => 'other',

    'destroyed'             => 'other',

    'delayed'               => 'other',

    'hold'                  => 'other',

    'remarks'               => 'other',

    'rts'                   => 'other',

    'lost'                  => 'other'

  ],





  'b2bShipStatus' => [

    'pending' => 'pending',

    'in_transit' => 'in_transit',

    'manifest'   => 'shipped',

    'manifested' => 'shipped',

    'scheduled'  => 'shipped',

    'picked_up'  => 'shipped',

    'dispatched' => 'ofd',

    'collected'  => 'shipped',

    'delivered'  => 'delivered',

    'cancelled'  => 'cancelled',

    'rto'        => 'rto',

    'dto'        => 'rto',

    'rto_delivered' => 'rto_delivered',

    'ofd'        => 'ofd',

    'fail'       => 'cancelled',

    'failed'     => 'cancelled',

    'draft'      => 'cancelled',

    'not_picked' => 'cancelled',

  ],



  'status' => ['pending', 'shipped', 'picked_up', 'in_transit', 'ofd', 'delivered', 'rto', 'rto_delivered', 'cancelled', 'ndr', 'other'],



  'b2bDraftStatus' => [

    'cancelled',

    'failed',

    'not_pickup'

  ],



  'delhiveryStatus' => [

    'in_transit'  => 'In Transit',

    'pending'     => 'Pending',

    'scheduled'   => 'Scheduled',

    'dispatched'  => 'Dispatched',

    'delivered'   => 'Delivered',

    'cancelled'   => 'Cancelled',

    'rto'         => 'RTO',

    'dto'         => 'DTO',

    'collected'   => 'Collected',

    'ofd'         => 'OFD',

  ],



  'smartrStatusCode' => [

    'MAN' => 'manifested',

    'CAN' => "cancelled",

    'PKA' => 'pickup_assigned',

    'PKU' => 'pickup_un-assigned',

    'OFP' => 'ofp',

    'PKF' => 'pickup_failed',

    'PKD' => 'picked_up',

    'IND' => 'in_scan_at_facility',

    'BGD' => 'bagged',

    'BGU' => 'de_bagged',

    'DPD' => 'departed',

    'ARD' => 'arrived',

    'RDC' => "reached_at_DC",

    'OFD' => 'ofd',

    'SUD' => 'un_delivered',

    'DDL' => 'delivered',

    'SDL' => 'delivered_self_pickup',

    'PDL' => 'delivered_partially',

    'NOI' => "no_info",

    'RDN' => 'redirection',

    'RTL' => 'rto_locked',

    'RTS' => 'rto_return_to_shipper',

    'RTD' => 'rto_delivered',

    'LST' => 'shipment_lost',

    'DMG' => 'damaged',

    'DSD' => 'destroyed',

    'DLD' => 'delayed',

    'HLD' => 'hold',

    'NIF' => 'no_info',

    'RMK' => 'remarks',

  ],



  'inTargosStatus' => [

    '221' => 'booked',

    '222' => 'manifest',

    '223' => 'in_transit',

    '224' => 'rts',

    '225' => 'rto',

    '226' => 'delivered',

    '227' => 'cancelled',

    '228' => 'dispatched',

    '229' => 'failed',

    '233' => 'ndr',

    '238' => 'ndr',

    '234' => 'lost',

    '235' => 'damaged'

  ],



  'b2cNdrStatus' => ["EOD-74", "EOD-15", "EOD-104", "EOD-43", "EOD-86", "EOD-11", "EOD-16", "EOD-69", "EOD-74", "EOD-3", "EOD-6", "ST-108"],



  'bluedart' => [

    'bluedart_apex',

    'bluedart_docx',

    'bluedart_surface',

    'bluedart',
    'bluedartetail',
    'bluedarttlogb2c surface'

  ],

  'delhiveryDomestic' => [

    'delhivery_0.5kg_surface',

    'delhivery_0.5kg_express',

    'delhivery_1kg_surface',

    'delhivery_1kg_express',

    'delhivery_5kg_surface',

    'delhivery_5kg_express',

    'delhivery_10kg_surface',

    'delhivery_10kg_express',

    'delhivery_surface',

    'delhivery_express',

    'delhivery_without_oda',

    'delhivery_small',
    'delhiveryb2c',
    'delhiverytlogexp'

  ],



  'delhivery' => [

    'delhivery',

    'Delhivery',

    'delhiveryrw'

  ],

  'smartr'    => [

    'smartr_surface',

    'smartr_air'

  ],

  'intargos'  => [

    'in_targos',

    'in_targos_delhivery_surface_0.5kg',

    'in_targos_bluedart-dartplus',

    'in_targos_dtdc_surface_0.5kg',

    'in_targos_dtdc_air_0.5kg',

    'in_targos_ecomexpress_1kg',

    'in_targos_ecomexpress_0.5kg',

    'in_targos_dtdc_priority_0.5x',

    'in_targos_dtdc_premium_0.5v',

    'in_targos_dtdc_priority_5x',

    'in_targos_dtdc_premium_5v',

    'in_targos_dtdc_ground_xpress_3d',

    'in_targos_dtdc_surface_10kg',

  ],



  'express' => [

    'delhivery_0.5kg_express',

    'delhivery_1kg_express',

    'delhivery_5kg_express',

    'delhivery_10kg_express',

    'delhivery_express'

  ],



  'surface' => [

    'delhivery_0.5kg_surface',

    'delhivery_1kg_surface',

    'delhivery_5kg_surface',

    'delhivery_10kg_surface',

    'delhivery_surface'

  ],



  'parentCourier' => [

    'delhivery',

    'delhivery_small',

    'bluedart',

    // 'intargos'

  ],



  'eshipz' => [

    'bluedart_b2c_air',

    'bluedart_b2c_surface'

  ],



  'paymentGatway' => [

    // 'phonepe',

    'website_duniya'

  ],



  'skipCourier' => [

    // 'bluedart_apex',

    // 'bluedart_docx',

    // 'bluedart_surface',

    // 'bluedart',

    // 'in_targos_bluedart-dartplus',

    'bluedart_b2c_air',

    'bluedart_b2c_surface'

  ],



  'courierLogo' => [

    'delhivery_small' => asset('delhiveryLogo.png'),

    'delhivery' => asset('delhiveryLogo.png'),

    'bluedart' => '',

  ],



  'intargosLogo' => [

    'in_targos_delhivery_surface_0.5kg' => asset('delhiveryLogo.png'),

    'in_targos_bluedart-dartplus' => asset('bludart_logo.png'),

    'in_targos_dtdc_surface_0.5kg' => asset('dtdc_logo.png'),

    'in_targos_dtdc_air_0.5kg' => asset('dtdc_logo.png'),

    'in_targos_ecomexpress_1kg' => asset('ecom_express.png'),

    'in_targos_ecomexpress_0.5kg' => asset('ecom_express.png'),

    'in_targos_dtdc_priority_0.5x' => asset('dtdc_logo.png'),

    'in_targos_dtdc_premium_0.5v' => asset('dtdc_logo.png'),

    'in_targos_dtdc_priority_5x' => asset('dtdc_logo.png'),

    'in_targos_dtdc_premium_5v' => asset('dtdc_logo.png'),

    'in_targos_dtdc_ground_xpress_3d' => asset('dtdc_logo.png'),

    'in_targos_dtdc_surface_10kg' => asset('dtdc_logo.png'),

  ],





  'parcelx_courire' => [

    'pxDTDC',

    'pxBluedart',

    'pxDelhivery',

    'pxEcomExpress',

    'pxEkart',

    'pxXPressBees',

    'pxShadowfax',

    'pxEkart B2B',

    'pxDelhivery B2B 6CFT',

    'pxGati'

  ],

  'insurance_charges' => [

    [

      'from_amount' => 0,

      'to_amount'   => 50000,

      'charge'      => 100,

      'charge_type' => 'flat',

      'type'        => 'insurance',

      'inc_type'    => 1, //1=ownere risk 0=carier risk

      'status'      => 1

    ],

    [

      'from_amount' => 50001,

      'to_amount'   => 5000000,

      'charge'      => 0.1,

      'charge_type' => 'persantage',

      'type'        => 'insurance',

      'inc_type'    => 1,

      'status'      => 1

    ],

    [

      'from_amount' => 0,

      'to_amount'   => 50000,

      'charge'      => 200,

      'charge_type' => 'flat',

      'type'        => 'insurance',

      'inc_type'    => 0,

      'status'      => 1

    ],

    [

      'from_amount'   => 50001,

      'to_amount' => 5000000,

      'charge'      => 0.6,

      'charge_type' => 'persantage',

      'type'        => 'insurance',

      'inc_type'    => 0,

      'status'      => 1

    ]

  ],



  'other_charges' => [

    [

      'min_kg' => 0,

      'max_kg' => 50,

      'charge' => 50,

      'charge_type' => 'flat',

      'type' => 'other-charges',

      'status' => 1,

      'other_type' => 'First Mile Charges'

    ],

    [

      'min_kg' => 51,

      'max_kg' => 50000,

      'charge' => 1.2,

      'charge_type' => 'persantage',

      'type' => 'other-charges',

      'status' => 1,

      'other_type' => 'First Mile Charges'

    ],

    [

      'min_kg' => 0,

      'max_kg' => 150,

      'charge' => 550,

      'charge_type' => 'flat',

      'type' => 'other-charges',

      'status' => 1,

      'other_type' => 'oda'

    ],

    [

      'min_kg' => 151,

      'max_kg' => 500000,

      'charge' => 4,

      'charge_type' => 'persantage',

      'type' => 'other-charges',

      'status' => 1,

      'other_type' => 'oda'

    ],

    [

      'min_kg' => 0,

      'max_kg' => 20,

      'charge' => 110,

      'charge_type' => 'flat',

      'type' => 'other-charges',

      'status' => 1,

      'other_type' => 'Other Charge'

    ],

    [

      'min_kg' => 21,

      'max_kg' => 500000,

      'charge' => 5.3,

      'charge_type' => 'persantage',

      'type' => 'other-charges',

      'status' => 1,

      'other_type' => 'Other Charge'

    ]

  ],



  'api_ids' => [

    '65181c4d47aa3637aa75f0b2' //Delhivery

  ],

  'package_ids' => [

    '6614e8e4d976e3156e777e22' //Delivery20kg_3.5S

  ],



  'agreement' => [

    'b2b' => [

      'docket' => 100,

      'fsc' => 20

    ],

    'b2c' => [

      'docket' => 22,

      'fsc' => 5

    ],

  ]



];

