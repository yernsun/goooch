<?php

// Setup demo data for Goooch theme

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** 
 * Setup demo pages
 * @return void
 */
function  goooch_setup_pages() {
    $pages = [
        [
            'title'   => 'About Us',
            'slug'   => 'about',
            'content' => 'This is the About Us page content.',
        ],
        [
            'title'   => 'Become Partner',
            'slug'   => 'become-partner',
            'content' => 'This is the Become Partner page content.',
        ],
        [
            'title'   => 'Terms & Conditions',
            'slug'   => 'terms-conditions',
            'content' => 'This is the Terms & Conditions page content.',
        ],
        [
            'title'   => 'Refund Policy',
            'slug'   => 'refund-policy',
            'content' => 'This is the Refund Policy page content.',
        ],
        [
            'title'   => 'Privacy Policy',
            'slug'   => 'privacy-policy',
            'content' => 'This is the Privacy Policy page content.',
        ],
        [
            'title'   => 'Disclaimer',
            'slug'   => 'disclaimer',
            'content' => 'This is the Disclaimer page content.',
        ]
    ];

    foreach ( $pages as $page ) {
        // Check if the page already exists
        if ( ! get_page_by_path( $page['slug'] ) ) {
            // Create the page
            wp_insert_post( [
                'post_title'   => wp_strip_all_tags( $page['title'] ),
                'post_name'    => $page['slug'],
                'post_content' => $page['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ] );
        }
    }
    return $pages;
}

/**
 * Setup demo products
                
 * <div class="flex">
                                                                                                
                                    <div class="w-full flex-shrink-0">
                                        <div class="list_bg grid grid-cols-1 md:grid-cols-3 gap-6">
                                                                                                                                            
                                                                                                 <a href="/gps" class="block rounded-[21px] p-6 bg-white  bg-gradient-to-br hover:from-[#BCDEFF66] hover:to-[#FFE2F266] hover:border-white transition-all duration-300">
                                                    <div class="mb-4">
                                                        <div class="flex items-center space-x-2 mb-3">
                                                                                                                            <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/home_product_logo_tracker-1.png" alt="iGPS Spoofer" class="w-7 h-7 rounded-[5px] object-cover">
                                                                                                                        <span class="text-lg font-medium text-[#333333]">iGPS Spoofer</span>
                                                        </div>
                                                        
                                                                                                                <p class="text-[20px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-2 min-h-[50px]">iGPS Spoofer-The Ultimate iOS Location Changer for iPhone</p>
                                                                
                                                           
                                                        
                                                                                                                <!-- <div class="mb-4 min-h-[150px] ">
                                                            <p class="text-[27px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-6"><p>Quickly change your iPhone GPS location with iGPS Spoofer-explore anywhere and use the safest Pok&eacute;monGo fake GPS iovstick for iPhone.&nbsp;</p></p>
                                                        </div> -->
                                                           <div class="text-[#2E2E2E] mb-4 line-clamp-5 min-h-[66px]"><p>Quickly change your iPhone GPS location with iGPS Spoofer-explore anywhere and use the safest PokémonGo fake GPS iovstick for iPhone.&nbsp;</p></div>
                                                        
                                                                        
                                                    </div>
                                                            
                                                            
                                                    
                                                    <!-- <div class="flex items-center space-x-2 text-[#5B36A2] font-bold mb-4">
                                                        <span>Learn More</span>
                                                        <svg class="w-6 h-2" fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 8">
                                                            <path stroke-linecap="round" stroke-width="1"
                                                                  d="M0 4h22M17 0l5 4-5 4"/>
                                                        </svg>
                                                    </div> -->

                                                    <div class="rounded-lg aspect-video overflow-hidden">
                                                                                                                    <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 4(1).png" alt="iGPS Spoofer" class="w-full h-full object-cover">
                                                                                                            </div>
                                                </a>
                                                                                                                                            
                                                                                                 <a href="/unlockandroid" class="block rounded-[21px] p-6 bg-white  bg-gradient-to-br hover:from-[#BCDEFF66] hover:to-[#FFE2F266] hover:border-white transition-all duration-300">
                                                    <div class="mb-4">
                                                        <div class="flex items-center space-x-2 mb-3">
                                                                                                                            <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 193.png" alt="Unlock for Android" class="w-7 h-7 rounded-[5px] object-cover">
                                                                                                                        <span class="text-lg font-medium text-[#333333]">Unlock for Android</span>
                                                        </div>
                                                        
                                                                                                                <p class="text-[20px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-2 min-h-[50px]">Unlock Phone Without Password</p>
                                                                
                                                           
                                                        
                                                                                                                <!-- <div class="mb-4 min-h-[150px] ">
                                                            <p class="text-[27px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-6"><p><span style="white-space: pre-wrap;">Forgot your phone password or PIN? Use Unlock for Android to unlock your phone without password or factory reset. </span><span style="white-space: pre-wrap;">Quickly remove screen locks or app locks if you forgot the password&mdash;100% secure and data-safe.</span><span style="white-space: pre-wrap;">nlock for Android to unlock your phone without password or factory reset. </span></p></p>
                                                        </div> -->
                                                           <div class="text-[#2E2E2E] mb-4 line-clamp-5 min-h-[66px]"><p><span style="white-space: pre-wrap;">Forgot your phone password or PIN? Use Unlock for Android to unlock your phone without password or factory reset. </span><span style="white-space: pre-wrap;">Quickly remove screen locks or app locks if you forgot the password—100% secure and data-safe.</span><span style="white-space: pre-wrap;">nlock for Android to unlock your phone without password or factory reset. </span></p></div>
                                                        
                                                                        
                                                    </div>
                                                            
                                                            
                                                    
                                                    <!-- <div class="flex items-center space-x-2 text-[#5B36A2] font-bold mb-4">
                                                        <span>Learn More</span>
                                                        <svg class="w-6 h-2" fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 8">
                                                            <path stroke-linecap="round" stroke-width="1"
                                                                  d="M0 4h22M17 0l5 4-5 4"/>
                                                        </svg>
                                                    </div> -->

                                                    <div class="rounded-lg aspect-video overflow-hidden">
                                                                                                                    <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 4.png" alt="Unlock for Android" class="w-full h-full object-cover">
                                                                                                            </div>
                                                </a>
                                                                                                                                            
                                                                                                 <a href="/phoneEraser" class="block rounded-[21px] p-6 bg-white  bg-gradient-to-br hover:from-[#BCDEFF66] hover:to-[#FFE2F266] hover:border-white transition-all duration-300">
                                                    <div class="mb-4">
                                                        <div class="flex items-center space-x-2 mb-3">
                                                                                                                            <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 193-1.png" alt="Phoneeraser" class="w-7 h-7 rounded-[5px] object-cover">
                                                                                                                        <span class="text-lg font-medium text-[#333333]">Phoneeraser</span>
                                                        </div>
                                                        
                                                                                                                <p class="text-[20px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-2 min-h-[50px]">PhoneEraser-Erase iOS Data Permanently</p>
                                                                
                                                           
                                                        
                                                                                                                <!-- <div class="mb-4 min-h-[150px] ">
                                                            <p class="text-[27px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-6"><p>Selling your phone? PhoneEraser permanently deletes all iOS data with no chance of recovery keeping your privacy fully protected.</p></p>
                                                        </div> -->
                                                           <div class="text-[#2E2E2E] mb-4 line-clamp-5 min-h-[66px]"><p>Selling your phone? PhoneEraser permanently deletes all iOS data with no chance of recovery keeping your privacy fully protected.</p></div>
                                                        
                                                                        
                                                    </div>
                                                            
                                                            
                                                    
                                                    <!-- <div class="flex items-center space-x-2 text-[#5B36A2] font-bold mb-4">
                                                        <span>Learn More</span>
                                                        <svg class="w-6 h-2" fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 8">
                                                            <path stroke-linecap="round" stroke-width="1"
                                                                  d="M0 4h22M17 0l5 4-5 4"/>
                                                        </svg>
                                                    </div> -->

                                                    <div class="rounded-lg aspect-video overflow-hidden">
                                                                                                                    <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 6.png" alt="Phoneeraser" class="w-full h-full object-cover">
                                                                                                            </div>
                                                </a>
                                                                                        
                                                                                    </div>
                                    </div>
                                                                    
                                    <div class="w-full flex-shrink-0">
                                        <div class="list_bg grid grid-cols-1 md:grid-cols-3 gap-6">
                                                                                                                                            
                                                                                                 <a href="//www.lastseennotify.com" class="block rounded-[21px] p-6 bg-white  bg-gradient-to-br hover:from-[#BCDEFF66] hover:to-[#FFE2F266] hover:border-white transition-all duration-300">
                                                    <div class="mb-4">
                                                        <div class="flex items-center space-x-2 mb-3">
                                                                                                                            <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/product_ic_tracker.png" alt="LastSeen Notify" class="w-7 h-7 rounded-[5px] object-cover">
                                                                                                                        <span class="text-lg font-medium text-[#333333]">LastSeen Notify</span>
                                                        </div>
                                                        
                                                                                                                <p class="text-[20px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-2 min-h-[50px]">Track WhatsApp Last Seen Responsibly</p>
                                                                
                                                           
                                                        
                                                                                                                <!-- <div class="mb-4 min-h-[150px] ">
                                                            <p class="text-[27px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-6"><p><span style="white-space: pre-wrap;">Stay informed with WhatsApp last seen tracker updates. </span><span style="white-space: pre-wrap;">Use LastSeen Notify to monitor WhatsApp activity ethically-ideal for parental control, digital safety, or productivity management.</span><span style="white-space: pre-wrap;">It's the easiest way to track WhatsApp activity with real-time alerts.</span></p></p>
                                                        </div> -->
                                                           <div class="text-[#2E2E2E] mb-4 line-clamp-5 min-h-[66px]"><p><span style="white-space: pre-wrap;">Stay informed with WhatsApp last seen tracker updates. </span><span style="white-space: pre-wrap;">Use LastSeen Notify to monitor WhatsApp activity ethically-ideal for parental control, digital safety, or productivity management.</span><span style="white-space: pre-wrap;">It's the easiest way to track WhatsApp activity with real-time alerts.</span></p></div>
                                                        
                                                                        
                                                    </div>
                                                            
                                                            
                                                    
                                                    <!-- <div class="flex items-center space-x-2 text-[#5B36A2] font-bold mb-4">
                                                        <span>Learn More</span>
                                                        <svg class="w-6 h-2" fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 8">
                                                            <path stroke-linecap="round" stroke-width="1"
                                                                  d="M0 4h22M17 0l5 4-5 4"/>
                                                        </svg>
                                                    </div> -->

                                                    <div class="rounded-lg aspect-video overflow-hidden">
                                                                                                                    <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 11-1.png" alt="LastSeen Notify" class="w-full h-full object-cover">
                                                                                                            </div>
                                                </a>
                                                                                                                                            
                                                                                                 <a href="//www.recoveryd.com" class="block rounded-[21px] p-6 bg-white  bg-gradient-to-br hover:from-[#BCDEFF66] hover:to-[#FFE2F266] hover:border-white transition-all duration-300">
                                                    <div class="mb-4">
                                                        <div class="flex items-center space-x-2 mb-3">
                                                                                                                            <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/product_ic_recovery.png" alt="RecoverD" class="w-7 h-7 rounded-[5px] object-cover">
                                                                                                                        <span class="text-lg font-medium text-[#333333]">RecoverD</span>
                                                        </div>
                                                        
                                                                                                                <p class="text-[20px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-2 min-h-[50px]">Android Data Recovery App for Deleted Messages</p>
                                                                
                                                           
                                                        
                                                                                                                <!-- <div class="mb-4 min-h-[150px] ">
                                                            <p class="text-[27px] font-semibold leading-[1.222] text-[#2E2E2E] mb-4 line-clamp-6"><p>Accidentally deleted photos or chats? RecoverD is the best Android datal recovery app to recover deleted messages, photos, and files in minutes. Restore lost conversations, images, and even WhatsApp datano root required.</p></p>
                                                        </div> -->
                                                           <div class="text-[#2E2E2E] mb-4 line-clamp-5 min-h-[66px]"><p>Accidentally deleted photos or chats? RecoverD is the best Android datal recovery app to recover deleted messages, photos, and files in minutes. Restore lost conversations, images, and even WhatsApp datano root required.</p></div>
                                                        
                                                                        
                                                    </div>
                                                            
                                                            
                                                    
                                                    <!-- <div class="flex items-center space-x-2 text-[#5B36A2] font-bold mb-4">
                                                        <span>Learn More</span>
                                                        <svg class="w-6 h-2" fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 8">
                                                            <path stroke-linecap="round" stroke-width="1"
                                                                  d="M0 4h22M17 0l5 4-5 4"/>
                                                        </svg>
                                                    </div> -->

                                                    <div class="rounded-lg aspect-video overflow-hidden">
                                                                                                                    <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 4-2.png" alt="RecoverD" class="w-full h-full object-cover">
                                                                                                            </div>
                                                </a>
                                                                                        
                                                                                            <div class="rounded-[21px] p-6 bg-white border border-gray-200 opacity-0"></div>
                                                                                    </div>
                                    </div>                                                                   </div>
 */
function goooch_setup_product_data() {
    
    $products = [
        [ // meta color in 'color' => '#00BCD4',
            'title'       => 'iGPS Spoofer',
            'slug'        => 'igps-spoofer',
            'description' => 'iGPS Spoofer-The Ultimate iOS Location Changer for iPhone',
            'content'     => 'Quickly change your iPhone GPS location with iGPS Spoofer-explore anywhere and use the safest PokémonGo fake GPS iovstick for iPhone.&nbsp;',
            'icon_url'   => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/home_product_logo_tracker-1.png',
            'featured_image_url' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 4(1).png',
            'meta'      => [
                'color' => '#00BCD4',
                'background' => 'linear-gradient(146deg, rgba(245, 230, 255, 0.40) 3.79%, rgba(255, 245, 222, 0.40) 98.24%)',
            ],

        ],
        [
            'title'       => 'Unlock for Android',
            'slug'        => 'unlock-for-android',
            'description' => 'Unlock Phone Without Password',
            'content'     => 'Forgot your phone password or PIN? Use Unlock for Android to unlock your phone without password or factory reset. Quickly remove screen locks or app locks if you forgot the password—100% secure and data-safe.',
            'icon_url'   => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 193.png',
            'featured_image_url' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 4.png',
            'meta'      => [
                'color' => '#2196F3',
                'background' => 'linear-gradient(146deg, rgba(222, 255, 233, 0.40) 3.79%, rgba(245, 230, 255, 0.40) 98.24%)',
            ],
        ],
        [
            'title'       => 'Phoneeraser',
            'slug'        => 'phoneeraser',
            'description' => 'PhoneEraser-Erase iOS Data Permanently',
            'content'     => 'Selling your phone? PhoneEraser permanently deletes all iOS data with no chance of recovery keeping your privacy fully protected.',
            'icon_url'   => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 193-1.png',
            'featured_image_url' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 6.png',
            'meta'      => [
                'color' => '#00BCD4',
                'background' => 'linear-gradient(146deg, rgba(184, 249, 243, 0.40) 3.79%, rgba(253, 255, 226, 0.40) 98.24%)',
            ],
        ],
        [
            'title'       => 'LastSeen Notify',
            'slug'        => 'lastseen-notify',
            'description' => 'Track WhatsApp Last Seen Responsibly',
            'content'     => 'Stay informed with WhatsApp last seen tracker updates. Use LastSeen Notify to monitor WhatsApp activity ethically-ideal for parental control, digital safety, or productivity management. It\'s the easiest way to track WhatsApp activity with real-time alerts.',
            'icon_url'   => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/product_ic_tracker.png',
            'featured_image_url' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 11-1.png',
            'meta'      => [
                'color' => '#2196F3',
                'background' => 'linear-gradient(146deg, rgba(222, 255, 233, 0.40) 3.79%, rgba(245, 230, 255, 0.40) 98.24%)',
            ],
        ],
        [
            'title'       => 'RecoverD',
            'slug'        => 'recoverd',
            'description' => 'Android Data Recovery App for Deleted Messages',
            'content'     => 'Accidentally deleted photos or chats? RecoverD is the best Android datal recovery app to recover deleted messages, photos, and files in minutes. Restore lost conversations, images, and even WhatsApp datano root required.',
            'icon_url'   => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/product_ic_recovery.png',
            'featured_image_url' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 4-2.png',
            'meta'      => [
                'color' => '#9C27B0',
                'background' => 'linear-gradient(146deg, rgba(188, 222, 255, 0.40) 3.79%, rgba(255, 226, 242, 0.40) 98.24%)',
            ],
        ],
    ];

    foreach ( $products as $product ) {
        // Check if the product already exists
        if ( ! get_page_by_path( $product['slug'], OBJECT, 'product' ) ) {
            // Create the product
            $post_id = wp_insert_post( [
                'post_title'   => wp_strip_all_tags( $product['title'] ),
                'post_name'    => $product['slug'],
                'post_content' => $product['content'],
                'post_excerpt' => $product['description'],
                'post_status'  => 'publish',
                'post_type'    => 'product',
                'meta_input'   => $product['meta'],
            ] );

            // Set featured image if provided
            // if ( ! empty( $product['icon_url'] ) ) {
            //     // Download image and set as featured image
            //     $image_id = media_sideload_image( $product['icon_url'], $post_id, null, 'id' );
            //     if ( ! is_wp_error( $image_id ) ) {
            //         set_post_thumbnail( $post_id, $image_id );
            //         // set featured image alt text
            //         if ( $image_id ) {
            //             update_post_meta( $image_id, '_wp_attachment_image_alt', $product['title'] );
            //         }
            //     }
            // }
            // Set featured image if provided
            if ( ! empty( $product['featured_image_url'] ) ) {
                // Download image and set as featured image
                $image_id = media_sideload_image( $product['featured_image_url'], $post_id, null, 'id' );
                if ( ! is_wp_error( $image_id ) ) {
                    update_post_meta( $post_id, '_thumbnail_id', $image_id );
                    // set featured image alt text
                    if ( $image_id ) {
                        update_post_meta( $image_id, '_wp_attachment_image_alt', $product['title'] );
                    }
                }
            }
        }
    }

}

function goooch_set_nav_menu_location_and_create_menu() {
    $menus = [
        [
            'name' => 'Footer Company',
            'location' => 'footer-company',
            'items'=> [
                [
                    'title' => 'About Us',
                    'slug'  => 'about',
                ],
                [
                    'title' => 'Become Partner',
                    'slug'  => 'become-partner',
                ],
                [
                    'title' => 'Terms & Conditions',
                    'slug'  => 'terms-conditions',
                ],
                [
                    'title' => 'Refund Policy',
                    'slug'  => 'refund-policy',
                ],
                [
                    'title' => 'Privacy Policy',
                    'slug'  => 'privacy-policy',
                ],
                [
                    'title' => 'Disclaimer',
                    'slug'  => 'disclaimer',
                ],
            ],
        ],
        [
            'name' => 'Header Menu',
            'location' => 'primary',
            'items'=> [
                [
                    'title' => 'Home',
                    'slug'  => '',
                ],
                [
                    'title' => 'Products',
                    'slug'  => 'products',
                    'children' => [
                        [
                            'title' => 'Product A',
                            'slug'  => 'product-a',
                        ],
                        [
                            'title' => 'Product B',
                            'slug'  => 'product-b',
                        ],
                    ],
                ],
                [
                    'title' => 'News',
                    'slug'  => 'news',
                ],
                [
                    'title' => 'Support',
                    'slug'  => 'support',
                ],
                // [
                //     'title' => 'Lauguage',
                //     'slug'  => 'language',
                // ],
            ]
        ]
    ];

    foreach ( $menus as $menu_data ) {
        // Check if the menu exists
        $menu = wp_get_nav_menu_object( $menu_data['name'] );
        if ( ! $menu ) {
            // Create the menu
            $menu_id = wp_create_nav_menu( $menu_data['name'] );

            // Add menu items
            foreach ( $menu_data['items'] as $item ) {
                $page = get_page_by_path( $item['slug'] );
                if ( $page ) {
                    $item_id = wp_update_nav_menu_item( $menu_id, 0, [
                        'menu-item-title'   => $item['title'],
                        'menu-item-object-id' => $page->ID,
                        'menu-item-object'  => 'page',
                        'menu-item-type'    => 'post_type',
                        'menu-item-status'  => 'publish',
                    ] );

                    // Add child items if any
                    if ( isset( $item['children'] ) && is_array( $item['children'] ) ) {
                        foreach ( $item['children'] as $child ) {
                            $child_page = get_page_by_path( $child['slug'] );
                            if ( $child_page ) {
                                wp_update_nav_menu_item( $menu_id, 0, [
                                    'menu-item-title'     => $child['title'],
                                    'menu-item-object-id' => $child_page->ID,
                                    'menu-item-object'    => 'page',
                                    'menu-item-type'      => 'post_type',
                                    'menu-item-status'    => 'publish',
                                    'menu-item-parent-id' => $item_id,
                                ] );
                            }
                        }
                    }
                }
            }

            // Assign menu to location
            $locations = get_theme_mod( 'nav_menu_locations' );
            $locations[ $menu_data['location'] ] = $menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }
    }

}

function goooch_setup_news() {
    if ( ! post_type_exists( 'news' ) ) {
        return;
    }
    else if ( get_posts( array( 'post_type' => 'news', 'posts_per_page' => 1 ) ) ) {
        // return; // News posts already exist, skip setup
    }
    $news_data = array(
        array(
            'title' => 'The impact of iPhone component verification on iOS 18 lock screen issues and the solutions!',
            'category' => 'Newsroom',
            'excerpt' => 'Recently, Apple introduced the "iPhone Component Verification" lock feature in the iOS 18 candidate release (RC), linking ...',
            'date' => 'Oct 23, 2025, 02:06 ET',
            'image' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 10(2).png',
            'link' => 'https://www.goooch.com/news/newsroom1',
        ),
        array(
            'title' => 'iPhone 16 faces major disaster: Touch control malfunctioning, frequent crashes. ReiBoot emerges as the savior.',
            'category' => 'Newsroom',
            'date' => 'Oct 23, 2025, 02:05 ET',
            'image' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 10(1).png',
            'link' => 'https://www.goooch.com/news/newsroom2',
        ),
        array(
            'title' => 'iOS 18 Siri animation remains unchanged: Reasons and Expectations',
            'category' => 'Newsroom',
            'date' => 'Oct 23, 2025, 02:04 ET',
            'image' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 11.png',
            'link' => 'https://www.goooch.com/news/newsroom3',
        ),
        array(
            'title' => '5 Recommended Android Emulators for 2024, Must-see for Game Players',
            'category' => 'Newsroom',
            'date' => 'Oct 23, 2025, 02:02 ET',
            'image' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 10-1.png',
            'link' => 'https://www.goooch.com/news/newsroom4',
        ),
        array(
            'title' => 'How does Pokémon throw an "excellent" ball? Pokémon Ball Dropping Technique',
            'category' => 'Newsroom',
            'date' => 'Oct 23, 2025, 01:56 ET',
            'image' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 10(4).png',
            'link' => 'https://www.goooch.com/news/newsroom5',
        ),
        array(
            'title' => 'Solution for the inability to pair Pokemo GO Plus',
            'category' => 'Newsroom',
            'date' => 'Oct 23, 2025, 01:52 ET',
            'image' => 'https://goooch-us.oss-us-west-1.aliyuncs.com/catalog/Rectangle 10.png',
            'link' => 'https://www.goooch.com/news/newsroom6',
        ),
        
        // ... Add more news items as needed
    );
    foreach ( $news_data as $news ) {
        // Check if the news post already exists
        if ( ! get_page_by_path( sanitize_title( $news['title'] ), OBJECT, 'news' ) ) {
            // Create the news post
            $post_id = wp_insert_post( array(
                'post_title'   => wp_strip_all_tags( $news['title'] ),
                'post_content' => $news['title'],
                'post_excerpt' => isset( $news['excerpt'] ) ? $news['excerpt'] : $news['title'],
                'post_status'  => 'publish',
                'post_type'    => 'news',
                // 'post_date'    => date( 'Y-m-d H:i:s', strtotime( $news['date'] ) ),
            ) );

            // Set featured image if provided
            if ( ! empty( $news['image'] ) ) {
                // Download image and set as featured image
                $image_id = media_sideload_image( $news['image'], $post_id, null, 'id' );
                if ( ! is_wp_error( $image_id ) ) {
                    set_post_thumbnail( $post_id, $image_id );
                    // set featured image alt text
                    if ( $image_id ) {
                        update_post_meta( $image_id, '_wp_attachment_image_alt', $news['title'] );
                    }
                }
            }

            // You can also add categories or tags if needed
        }
    }
}

function goooch_setup_demo_data() {
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    // compare the version of theme to avoid duplicate setup
    if ( GOOOCH_THEME_VERSION === get_option( 'goooch_demo_data_installed_version' ) ) { 
        // return;
    }
    goooch_setup_news();
    // goooch_setup_pages();
    // goooch_setup_product_data();
    // goooch_set_nav_menu_location_and_create_menu();
    // update_option( 'goooch_demo_data_installed_version', GOOOCH_THEME_VERSION );
}


