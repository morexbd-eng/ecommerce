<!-- ===== CATEGORY MEGA MENU COMPONENT START ===== -->
<div class="relative max-sm:order-3 max-sm:w-full">
    <button data-toggle="mymenu_1" class="btn btn-red max-sm:w-full has-icon-dropdown">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" class="lucide lucide-menu">
            <line x1="4" x2="20" y1="12" y2="12"></line>
            <line x1="4" x2="20" y1="6" y2="6"></line>
            <line x1="4" x2="20" y1="18" y2="18"></line>
        </svg>
        All categories
    </button>
    <menu id="mymenu_1" hidden class="dropdown">
        <ul id="main-megamenu" class="nav-col">
            <li class="loading-item">
                <span>Loading categories...</span>
            </li>
        </ul>
    </menu>
</div>

<script src="{{ asset('plugins/ajax/libs/jquery/3.7.1/jquery-3.6.0.min.js') }}"></script>
<script>
    $(document).ready(function() {
        let allCategories = [];
        let isMobile = window.innerWidth <= 768;
        
        function loadCategories() {
            $.ajax({
                url: "/api/get-categories",
                type: "GET",
                dataType: "json",
                success: function(res) {
                    if ((res.success && res.categories && res.categories.length > 0) || 
                        (res.categories && res.categories.length > 0)) {
                        allCategories = res.categories;
                        renderCategories(res.categories);
                    } else {
                        showError('No categories found');
                    }
                }
            });
        }
        
        function renderCategories(categories, level = 0) {
            const visibleCount = 5;
            let html = '';
            categories.forEach((category, index) => {
                let isHidden = level === 0 && index >= visibleCount;
                let hasSubcategories = category.subcategories && category.subcategories.length > 0;
                let subcategoryCount = hasSubcategories ? category.subcategories.length : 0;
                html += `
                    <li class="nav-items ${isHidden ? 'hidden-item' : ''}" data-level="${level}">
                        <a href="${category.slug ? '/category/' + category.slug : '#'}" class="nav-link">
                            <span class="category-name">
                                ${escapeHtml(category.name)}
                                ${subcategoryCount > 0 ? `<span class="category-count">(${subcategoryCount})</span>` : ''}
                            </span>
                            ${hasSubcategories ? '<span class="dropdown-arrow"><i class="bi bi-chevron-right"></i></span>' : ''}
                        </a>
                        ${hasSubcategories ? renderSubmenu(category.subcategories, level + 1) : ''}
                    </li>
                `;
            });
            
            if (level === 0) {
                $('#main-megamenu').html(html);
                if (categories.length > visibleCount) {
                    $('.hidden-item').hide();
                    addLoadMoreButton();
                }
                attachEvents();
            }
        }
        
        function renderSubmenu(subcategories, level) {
            if (!subcategories || subcategories.length === 0) {
                return '';
            }
            
            let html = '<ul class="sub-menu">';
            
            if (level === 1) {
                html += '<li class="submenu-header"><span>Subcategories</span></li>';
            }
            
            subcategories.forEach(sub => {
                let hasDeeperSubs = sub.subcategories && sub.subcategories.length > 0;
                html += `
                    <li class="sub-nav-items" data-level="${level}">
                        <a href="${sub.slug ? '/subcategory/' + sub.slug : '#'}" class="sub-nav-link">
                            <span class="category-name">${escapeHtml(sub.name)}</span>
                        </a>
                    </li>
                `;
            });
            
            html += '</ul>';
            return html;
        }
        
        function addLoadMoreButton() {
            $('.loadmore').remove();
            const loadMoreHtml = `<li class="loadmore"><span class="loadmore-text">+ More Categories</span></li>`;
            $('#main-megamenu').append(loadMoreHtml);
            
            $('.loadmore').off('click').on('click', function(e) {
                e.stopPropagation();
                const hiddenItems = $('.hidden-item');
                const $this = $(this);
                if ($this.hasClass('open')) {
                    hiddenItems.slideUp(300);
                    $this.removeClass('open');
                    $this.find('.loadmore-text').text('+ More Categories');
                } else {
                    hiddenItems.slideDown(300);
                    $this.addClass('open');
                    $this.find('.loadmore-text').text('- Less Categories');
                }
            });
        }
        
        function attachEvents() {
            // Desktop
            if (!isMobile) {
                $('.nav-items').on('mouseenter', function() {
                    $(this).find('.sub-menu').first().show();
                });
                $('.nav-items').on('mouseleave', function() {
                    $(this).find('.sub-menu').first().hide();
                });
            } 
            else {
                $('.nav-items > a').off('click').on('click', function(e) {
                    const $parent = $(this).parent('.nav-items');
                    const $submenu = $parent.children('.sub-menu');        
                    if ($submenu.length) {
                        e.preventDefault();
                        $('.nav-items, .sub-nav-items').not($parent)
                            .removeClass('active')
                            .find('.sub-menu')
                            .slideUp(200);
                        $parent.toggleClass('active');
                        $submenu.slideToggle(200);
                    }
                });
                
                $('.sub-nav-items > a').off('click').on('click', function(e) {
                    const $parent = $(this).parent('.sub-nav-items');
                    const $submenu = $parent.children('.sub-menu');
                    if ($submenu.length) {
                        e.preventDefault();
                        $parent.toggleClass('active');
                        $submenu.slideToggle(200);
                    }
                });
            }
            
            const $button = $('[data-toggle="mymenu_1"]');
            const $menu = $('#mymenu_1');
            $button.off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if ($menu.is('[hidden]')) {
                    $menu.removeAttr('hidden').hide().fadeIn(200);
                    $button.addClass('active');
                } else {
                    $menu.fadeOut(200, function() {
                        $menu.attr('hidden', 'hidden');
                    });
                    $button.removeClass('active');
                }
            });
            
            // Close the menu if the user clicks outside of it
            $(document).off('click.hideMenu').on('click.hideMenu', function(e) {
                if (!$button.is(e.target) && $button.has(e.target).length === 0 && 
                    !$menu.is(e.target) && $menu.has(e.target).length === 0) {
                    if (!$menu.is('[hidden]')) {
                        $menu.fadeOut(200, function() {
                            $menu.attr('hidden', 'hidden');
                        });
                        $button.removeClass('active');
                    }
                }
            });
            $menu.off('click').on('click', function(e) {
                e.stopPropagation();
            });
        }
        
        function showError(message) {
            $('#main-megamenu').html(`<li class="error-item"><span>⚠️ ${escapeHtml(message)}</span></li>`);
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>"']/g, function(match) {
                const escapeMap = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                };
                return escapeMap[match];
            });
        }
        
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const newIsMobile = window.innerWidth <= 768;
                if (isMobile !== newIsMobile) {
                    isMobile = newIsMobile;
                    if (allCategories.length > 0) {
                        renderCategories(allCategories);
                    }
                }
                if (!isMobile) {
                    $('.sub-menu').hide();
                    $('.nav-items, .sub-nav-items').removeClass('active');
                }
            }, 250);
        });
        loadCategories();
    });
</script>
<!-- ===== CATEGORY MEGA MENU COMPONENT END ===== -->