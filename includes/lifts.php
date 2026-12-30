<?php
/* Lift types. Add, remove or edit an entry and the menu, cards, hero and form follow. */
return [
    'passenger-lifts' => [
        'name' => 'Passenger lifts',
        'image' => 'lobby.webp', 'alt' => 'Two steel lift doors in a bright apartment lobby',
        'short' => 'Everyday lifts for apartments, offices and shops.',
        'intro' => 'A passenger lift gets used all day, by everyone in the building. We plan the car size, doors and finish around how many people you have and how many floors they travel.',
        'suits' => ['Apartment blocks', 'Offices', 'Shops and showrooms', 'Hotels and lodges'],
        'choices' => ['Car size' => 'Based on the number of residents or staff and the busiest time of day.', 'Doors' => 'Automatic or manual doors, opening to one side or from the centre.', 'Cabin finish' => 'Steel, laminate, mirror and lighting options to match your lobby.'],
    ],
    'home-lifts' => [
        'name' => 'Home lifts',
        'image' => 'home.webp', 'alt' => 'Double-height living room with a staircase to the upper floor',
        'short' => 'Compact lifts for houses, duplexes and villas.',
        'intro' => 'A home lift makes every floor easy to reach for parents, children and anyone who finds stairs hard. We work with the space you have, in a new house or one you already live in.',
        'suits' => ['Independent houses', 'Duplexes', 'Villas', 'Homes with elderly residents'],
        'choices' => ['Location' => 'Inside the stairwell, in a corner of the house or on an outside wall.', 'Car size' => 'Small enough for the plan, with room for a wheelchair if you need it.', 'Look' => 'Cabin panels, handrails and lighting chosen to suit your interior.'],
    ],
    'hospital-lifts' => [
        'name' => 'Hospital lifts',
        'image' => 'hosp.webp', 'alt' => 'Clean, bright hospital corridor with seating',
        'short' => 'Deep, wide cars that take a stretcher and staff.',
        'intro' => 'Hospital lifts carry beds, stretchers and wheelchairs along with the people looking after them. The car depth, door width and floor levelling matter most, so we settle those first.',
        'suits' => ['Hospitals', 'Nursing homes', 'Clinics', 'Diagnostic centres'],
        'choices' => ['Car depth' => 'Sized to the beds and stretchers you use.', 'Door width' => 'Wide openings so beds move in and out without a struggle.', 'Surfaces' => 'Smooth panels that are simple to wipe down.'],
    ],
    'goods-lifts' => [
        'name' => 'Goods lifts',
        'image' => 'ware.webp', 'alt' => 'Large, empty industrial warehouse with a polished floor',
        'short' => 'Strong platforms for stock, materials and machinery.',
        'intro' => 'Goods lifts take hard use. Tell us the heaviest load, its size and how it is moved, by hand, trolley or pallet truck, and we plan the platform and structure around it.',
        'suits' => ['Warehouses', 'Factories', 'Showrooms', 'Kitchens and stores'],
        'choices' => ['Load' => 'Rated for your heaviest regular load, with the trolley included.', 'Platform' => 'Sized to the goods, with hard-wearing flooring.', 'Gates' => 'Openings on one side or two, to suit your loading route.'],
    ],
    'capsule-lifts' => [
        'name' => 'Capsule lifts',
        'image' => 'capsule.webp', 'alt' => 'Two gold capsule lifts moving past balconies in an atrium',
        'short' => 'Glass-sided lifts that show off the building.',
        'intro' => 'A capsule lift is part of the architecture. Glass panels give passengers a view and give your building a feature people remember.',
        'suits' => ['Shopping centres', 'Hotels', 'Function halls', 'Showrooms'],
        'choices' => ['Shape' => 'Curved, straight or half-round glass fronts.', 'Position' => 'Inside an atrium or on an outside face of the building.', 'Finish' => 'Metal colour, lighting and ceiling design.'],
    ],
    'cabins-and-doors' => [
        'name' => 'Cabins and doors',
        'image' => 'steel.webp', 'alt' => 'Lift cabin interior with steel doors and wood side panels',
        'short' => 'Metal cabin panels and doors, made to measure.',
        'intro' => 'We cut and form metal parts at our own workshop in Enikepadu, so cabins and doors can be made to the size and design you choose.',
        'suits' => ['New lifts', 'Worn or dated cabins', 'Lobby upgrades', 'Non-standard openings'],
        'choices' => ['Material' => 'Steel, laminate or a mix of the two.', 'Pattern' => 'Plain, brushed or cut designs.', 'Details' => 'Handrails, mirrors, ceilings and lighting.'],
    ],
];
