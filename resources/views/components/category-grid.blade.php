<section class="pb-5">
    <div class="container">
        <ul id="category-list" class="row lg:row-cols-6 sm:row-cols-4 row-cols-2 gap-2">
            <!-- Dynamic categories will load here -->
        </ul>
    </div>
</section>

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
                    if (res.categories && res.categories.length > 0) {
                        allCategories = res.categories;
                        renderCategories(allCategories);
                    } else {
                        showError('No categories found');
                    }
                }
            });
        }

        function renderCategories(categories) {
            let html = '';
            let limit = isMobile ? 4 : 6;
            categories.slice(0, limit).forEach(cat => {
                html += `
                <li>
                    <a href="/category/${cat.slug}"
                        class="text-decoration-none bg-neutral-100 hover:bg-neutral-200 rounded p-4 pb-3 text-initial d-flex flex-col">
                        <p class="h-14">${escapeHtml(cat.name)}</p>
                        <img class="align-self-end w-25 h-25 mix-blend-mode-multiply"
                             src="${cat.image ? '/storage/' + cat.image : '/images/default.png'}"
                             alt="${escapeHtml(cat.name)}">
                    </a>
                </li>
            `;
            });

            $('#category-list').html(html);
        }

        function showError(msg) {
            $('#category-list').html(`<li class="text-danger">${msg}</li>`);
        }

        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }

        // Load categories
        loadCategories();
    });
</script>
