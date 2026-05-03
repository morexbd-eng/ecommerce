<div class="container-fluid page-builder-ltr">
    <div class="row row_z1do  footer--center  row-color ">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col_x6fe  float_none container">
            <div class="row row_wprs" id="footerCategories"></div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function () {
            $.ajax({
                url: "/api/get-categories",
                type: "GET",
                success: function (res) {
                    let html = '';
                    res.categories.forEach(category => {
                        html += `
                            <div class="col-lg-15 col-md-15 col-sm-4 col-xs-6 footer--link">
                                <h3 class="title-footer">
                                    <a href="/category/${category.slug}">
                                        ${category.name}
                                    </a>
                                </h3>
                             <ul class="links">
                        `;
                        // subcategories
                        category.subcategories.forEach(sub => {
                            html += `
                                <li>
                                    <a href="/subcategory/${sub.slug}">
                                        ${sub.name}
                                    </a>
                                </li>
                            `;
                        });
                        html += `
                                </ul>
                            </div>
                        `;
                    });
                    $('#footerCategories').html(html);
                }
            });
        });
    </script>
@endpush