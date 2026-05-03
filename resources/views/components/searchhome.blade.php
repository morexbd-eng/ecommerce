<div id="sosearchpro" class="sosearchpro-wrapper so-search ">
    <form method="GET" action="index.php">
        <div id="search0" class="search input-group form-group">
            <div class="select_category filter_type  icon-select">
                <select id="categoryDropdown" class="no-border" name="category_id">
                    <option value="0">All Categories</option>
                </select>
            </div>
            <input class="autosearch-input form-control" type="text" value="" size="50" autocomplete="off" placeholder="Search" name="search">

            <span class="input-group-btn">
                <button type="submit" class="button-search btn btn-default btn-lg" name="submit_search">
                    <i class="fa fa-search"></i>
                    <span class="hidden">Search</span>
                </button>
            </span>
        </div>
        <input type="hidden" name="route" value="product/search">
    </form>
</div>

@push('scripts')
<script>
$(document).ready(function () {

    $.ajax({
        url: "/api/get-categories",
        type: "GET",
        success: function (response) {

            let categories = response.categories;
            let html = '<option value="0">All Categories</option>';

            categories.forEach(category => {

                // Category
                html += `<option value="${category.id}"> ✔ ${category.name}</option>`;

                // Subcategory
                category.subcategories.forEach(sub => {
                    html += `<option value="${sub.id}"> ➜ ${sub.name}</option>`;
                });

            });

            $('#categoryDropdown').html(html);
        }
    });

});
</script>
@endpush
