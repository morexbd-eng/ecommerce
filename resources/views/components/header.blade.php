<header class="border-bottom">
    <!-- header-top-bar -->
    <section class="bg-neutral-100 py-2">
        <div class="container">
            <div class="d-flex justify-content-between max-sm:text-sm">
                <p class="text-secondary">Manhattan, New York, USA</p>
                <div class="gap-4 d-flex">
                    <a href="#" class="text-secondary">Support</a>
                    <a href="#" class="text-secondary">English | USD </a>
                </div>
            </div>
        </div>
    </section>
    <!-- header-top-bar end.//-->
    <!-- header-main-part -->
    <section>
        <div class="container max-sm:px-">
            <div class="d-flex max-sm:flex-wrap py-4  gap-2 align-items-center justify-content-between">
                <div class="d-flex align-items-center mr-4">
                    <button class="btn btn-default btn-icon mr-2 sm:d-none">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            color="currentColor" fill="none">
                            <path d="M4 5L20 5" stroke="currentColor" stroke-width="2"></path>
                            <path d="M4 12L20 12" stroke="currentColor" stroke-width="2"></path>
                            <path d="M4 19L20 19" stroke="currentColor" stroke-width="2"></path>
                        </svg>
                    </button>
                    <!-- brand-logo -->
                    <x-application-logo width="200" />
                    <!-- brand-logo end.//-->
                </div>

                <!-- Category Menu -->
                <x-category-menu />
                
                <!-- header search -->
                <div class="lg:flex-grow max-sm:order-2 max-sm:w-full lg:mr-5">
                    <form class="d-flex w-full mr-5">
                        <div class="relative w-full">
                            <input type="search" class="form-control  rounded-right-0" list="search_suggest"
                                placeholder="Search country">
                        </div>
                        <button class="rounded-left-0 btn btn-default btn-icon" style="margin-left:-1px">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                <!-- header search end.// -->

                <!-- header buttons -->
                <div class="d-flex gap-1 lg:justify-content-end">

                    <a href="{{ route('login') }}" class="btn btn-neutral">
                        <span class="icon"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg></span>
                        <span class="max-lg:d-none">Sign in </span>
                    </a>

                    <button class="btn btn-neutral">
                        <span class="icon"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart">
                                <path
                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z">
                                </path>
                            </svg> </span>
                        <span class="max-lg:d-none">Wishlist (0) </span>
                    </button>

                    <!-- button with dropdown  -->
                    <div class="relative">
                        <button data-toggle="mycart_1" class="btn btn-neutral has-icon-dropdown">
                            <span class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-shopping-cart">
                                    <circle cx="8" cy="21" r="1"></circle>
                                    <circle cx="19" cy="21" r="1"></circle>
                                    <path
                                        d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12">
                                    </path>
                                </svg>
                            </span>
                            <span>Cart (2) </span>
                        </button>
                        <menu id="mycart_1" class="dropdown right-0 d-none">
                            <p class="text-secondary p-3 text-center min-w-60">
                                Your cart is empty
                            </p>
                        </menu>
                    </div>
                    <!-- button with dropdown .//end  -->
                </div>
                <!-- header buttons end.//-->
            </div>
        </div> <!-- container end.// -->
    </section>
    <!-- header-main-part end.//-->
</header>
