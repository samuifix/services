
<script type="text/javascript">
    // Wait for jQuery to be available
    (function() {
        function initSelect2() {
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                (function($){
                    "use strict"
                    $(document).ready(function(){
            $('#search_by_city').select2({
                placeholder: `<?php echo e(__('search city')); ?>`,
                ajax: {
                    type: 'get',
                    url: "<?php echo e(route('user.country.city.ajax.search')); ?>",
                    dataType: 'json',
                    data: function (params) {
                        let country_id = $("#search_by_country").val();
                        return {
                            q: params.term, // search term
                            country_id: country_id,
                        };
                    },
                    delay: 250,
                    processResults: function (response) {
                        console.log(response.data);
                        return {
                            results:  $.map(response, function (item) {
                                return {
                                    text: item.service_city,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
                    });

                });
                }(jQuery));
            } else {
                // Retry after a short delay
                setTimeout(initSelect2, 100);
            }
        }
        initSelect2();
    })();
</script>
<?php /**PATH C:\laragon\www\services\@core\resources\views/frontend/partials/inline-scripts.blade.php ENDPATH**/ ?>