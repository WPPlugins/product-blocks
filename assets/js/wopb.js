(function($) {
    'use strict';

    // *************************************
    // Flex Menu
    // *************************************
    $(document).ready(function(){
        $('ul.wopb-flex-menu').flexMenu();
    });
       

    // *************************************
    // Loadmore Append
    // *************************************
    $('.wopb-loadmore-action').on('click', function(e){
        e.preventDefault();

        let that    = $(this),
            parents = that.closest('.wopb-block-wrapper'),
            paged   = parseInt(that.data('pagenum')),
            pages   = parseInt(that.data('pages'));
        
        if(that.hasClass('wopb-disable')){
            return
        }else{
            paged++;
            that.data('pagenum', paged);
            if(paged == pages){
                $(this).addClass('wopb-disable');
            }else{
                $(this).removeClass('wopb-disable');
            }
        }

        $.ajax({
            url: wopb_data.ajax,
            type: 'POST',
            data: {
                action: 'wopb_load_more', 
                paged: paged ,
                blockId: that.data('blockid'),
                postId: that.data('postid'),
                blockName: that.data('blockname'),
                wpnonce: wopb_data.security
            },
            beforeSend: function() {
                parents.addClass('wopb-loading-active');
            },
            success: function(data) {
                $(data).insertBefore( parents.find('.wopb-loadmore-insert-before') );
            },
            complete:function() {
                parents.removeClass('wopb-loading-active');
            },
            error: function(xhr) {
                console.log('Error occured.please try again' + xhr.statusText + xhr.responseText );
                parents.removeClass('wopb-loading-active');
            },
        });
    });


    // *************************************
    // Filter
    // *************************************
    $('.wopb-filter-wrap li a').on('click', function(e){
        e.preventDefault();

        if($(this).closest('li').hasClass('filter-item')){
            let that    = $(this),
                parents = that.closest('.wopb-filter-wrap'),
                wrap = that.closest('.wopb-block-wrapper');

                parents.find('a').removeClass('filter-active');
                that.addClass('filter-active');

            $.ajax({
                url: wopb_data.ajax,
                type: 'POST',
                data: {
                    action: 'wopb_filter', 
                    taxtype: parents.data('taxtype'),
                    taxonomy: that.data('taxonomy'),
                    blockId: parents.data('blockid'),
                    postId: parents.data('postid'),
                    blockName: parents.data('blockname'),
                    wpnonce: wopb_data.security
                },
                beforeSend: function() {
                    wrap.addClass('wopb-loading-active');
                },
                success: function(data) {
                    wrap.find('.wopb-block-items-wrap').html(data);
                },
                complete:function() {
                    wrap.removeClass('wopb-loading-active');
                },
                error: function(xhr) {
                    console.log('Error occured.please try again' + xhr.statusText + xhr.responseText );
                    wrap.removeClass('wopb-loading-active');
                },
            });
        }
    });


    // *************************************
    // Pagination Number
    // *************************************
    function showHide(parents, pageNum, pages) {
        if (pageNum == 1) {
            parents.find('.wopb-prev-page-numbers').hide()
            parents.find('.wopb-next-page-numbers').show()
        } else if (pageNum == pages){
            parents.find('.wopb-prev-page-numbers').show()
            parents.find('.wopb-next-page-numbers').hide()
        } else {
            parents.find('.wopb-prev-page-numbers').show()
            parents.find('.wopb-next-page-numbers').show()
        }


        if(pageNum > 2) {
            parents.find('.wopb-first-pages').show()
            parents.find('.wopb-first-dot').show()
        }else{
            parents.find('.wopb-first-pages').hide()
            parents.find('.wopb-first-dot').hide()
        }
        
        if(pages > pageNum + 1){
            parents.find('.wopb-last-pages').show()
            parents.find('.wopb-last-dot').show()
        }else{
            parents.find('.wopb-last-pages').hide()
            parents.find('.wopb-last-dot').hide()
        }
    }

    function serial(parents, pageNum, pages){
        let datas = pageNum <= 2 ? [1,2,3] : ( pages == pageNum ? [pages-2,pages-1, pages] : [pageNum-1,pageNum,pageNum+1] )
        let i = 0
        parents.find('.wopb-center-item').each(function() {
            if(pageNum == datas[i]){
                $(this).addClass('pagination-active')
            }
            $(this).attr('data-current', datas[i]).find('a').text(datas[i])
            i++
        });
    }

    $('.wopb-pagination-ajax-action li').on('click', function(e){
        e.preventDefault();

        let that    = $(this),
            parents = that.closest('.wopb-pagination-ajax-action'),
            wrap = that.closest('.wopb-block-wrapper');

        let pageNum = 1;
        let pages = parents.attr('data-pages');
        
        if( that.data('current') ){
            pageNum = Number(that.attr('data-current'))
            parents.attr('data-paged', pageNum).find('li').removeClass('pagination-active')
            serial(parents, pageNum, pages)
            showHide(parents, pageNum, pages)
        } else {
            if (that.hasClass('wopb-prev-page-numbers')) {
                pageNum = Number(parents.attr('data-paged')) - 1
                parents.attr('data-paged', pageNum).find('li').removeClass('pagination-active')
                parents.find('li[data-current="'+pageNum+'"]').addClass('pagination-active')
                serial(parents, pageNum, pages)
                showHide(parents, pageNum, pages)
            } else if (that.hasClass('wopb-next-page-numbers')) {
                pageNum = Number(parents.attr('data-paged')) + 1
                parents.attr('data-paged', pageNum).find('li').removeClass('pagination-active')
                parents.find('li[data-current="'+pageNum+'"]').addClass('pagination-active')
                serial(parents, pageNum, pages)
                showHide(parents, pageNum, pages)
            }
        }

        const post_ID = (parents.parents('.wopb-shortcode').length != 0) ? parents.parents('.wopb-shortcode').data('postid') : parents.data('postid');

        if(pageNum){
            $.ajax({
                url: wopb_data.ajax,
                type: 'POST',
                data: {
                    action: 'wopb_pagination', 
                    paged: pageNum,
                    blockId: parents.data('blockid'),
                    postId: post_ID,
                    blockName: parents.data('blockname'),
                    wpnonce: wopb_data.security
                },
                beforeSend: function() {
                    wrap.addClass('wopb-loading-active');
                },
                success: function(data) {
                    wrap.find('.wopb-block-items-wrap').html(data);
                    if($(window).scrollTop() > wrap.offset().top){
                        $([document.documentElement, document.body]).animate({
                            scrollTop: wrap.offset().top - 50
                        }, 100);
                    }

                },
                complete:function() {
                    wrap.removeClass('wopb-loading-active');
                },
                error: function(xhr) {
                    console.log('Error occured.please try again' + xhr.statusText + xhr.responseText );
                    wrap.removeClass('wopb-loading-active');
                },
            });
        }
    });
    
    // *************************************
    // SlideShow
    // *************************************
    $('.wopb-product-blocks-slide').each(function () {
        const that = $(this)
        const slideBrealpoint = that.data('slidestoshow').split('-');
        that.slick({
            arrows:         that.data('showarrows') ? true : false,
            dots:           that.data('showdots') ? true : false,
            infinite:       true,
            speed:          500,
            slidesToShow:   parseInt(slideBrealpoint[0]),
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 1199,
                    settings: {
                        slidesToShow: parseInt(slideBrealpoint[1]),
                        slidesToScroll: 1,
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: parseInt(slideBrealpoint[2]),
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: parseInt(slideBrealpoint[3]),
                        slidesToScroll: 1
                    }
                }
            ],
            autoplay:       that.data('autoplay') ? true : false,
            autoplaySpeed:  that.data('slidespeed') || 3000,
            cssEase:        "linear",
            prevArrow:      that.parent().find('.wopb-slick-prev').html(),
            nextArrow:      that.parent().find('.wopb-slick-next').html(),
        });
        that.show();
    });
    

    // *************************************
    // Variable Product Not Added in Cart
    // *************************************
    $('.add_to_cart_button').on('click', function(e){
        if($(this).hasClass('ajax_add_to_cart')){
            const urlData = $(this).attr('href');
            if(!urlData.includes('?add-to-cart=')){
                if(urlData.includes('http')){
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    window.location.href = urlData;
                }
            }
        }
    });


    $('.wopb-modal-close').on('click', function(e){
        e.preventDefault();
        $(this).closest('.wopb-modal-wrap').removeClass('active');
    });


    document.addEventListener('keydown', function(e) {
        if(e.keyCode === 27){
            $('.wopb-modal-wrap').removeClass('active');
        }
    });


    // Loopcounter
    window.loopcounter = function (idWarp) {
        if (typeof idWarp != 'undefined') {
            let date = $(idWarp).data('date');
            if (typeof date != 'undefined') {
                var start = new Date(date),
                end = new Date(),
                diff = new Date(start - end),
                time = diff / 1000 / 60 / 60 / 24;

                var day = parseInt(time);
                var hour = parseInt(24 - (diff / 1000 / 60 / 60) % 24);
                var min = parseInt(60 - (diff / 1000 / 60) % 60);
                var sec = parseInt(60 - (diff / 1000) % 60);

                counterDate(idWarp, day, hour, min, sec);

                var interval = setInterval(function () {
                    if (sec == 0 && min != 0) {
                        min--;
                        sec = 60;
                    }
                    if (min == 0 && sec == 0 && hour != 0) {
                        hour--;
                        min = 59;
                        sec = 60;
                    }
                    if (min == 0 && sec == 0 && hour == 0 && day != 0) {
                        day--;
                        hour = 23;
                        min = 59;
                        sec = 60;
                    }
                    if (min == 0 && sec == 0 && hour == 0 && day == 0) {
                        clearInterval(interval);
                    } else {
                        sec--;
                    }
                    counterDate(idWarp, day, hour, min, sec);
                }, 1000);

                function counterDate(id, day, hour, min, sec) {
                    if (time < 0) { day = hour = min = sec = 0; }
                    $(id).find('.wopb-deals-counter-days').html(counterDoubleDigit(day));
                    $(id).find('.wopb-deals-counter-hours').html(counterDoubleDigit(hour));
                    $(id).find('.wopb-deals-counter-minutes').html(counterDoubleDigit(min));
                    $(id).find('.wopb-deals-counter-seconds').html(counterDoubleDigit(sec));
                }
                function counterDoubleDigit(arg) {
                    if (arg.toString().length <= 1) {
                        arg = ('0' + arg).slice(-2);
                    }
                    return arg;
                }
            }
        }
    }

    if (typeof loopcounter !== 'undefined') {
        if ($('.wopb-product-deals').length > 0) {
            $('.wopb-product-deals').each(function(i, obj) {
                loopcounter(obj);
            });
        }
    }


    
    // ------------------------
    // Quick Add Action
    // ------------------------
    $('.wopb-cart-action').on('click', function(e){
        const that = $(this);
        if (!that.hasClass('wopb-active')) {
            e.preventDefault();
        }
        $.ajax({
            url: wopb_data.ajax,
            type: 'POST',
            data: {
                action: 'wopb_addcart', 
                postid: $(this).data('postid'),
                wpnonce: wopb_data.security
            },
            beforeSend: function() {},
            success: function(data) {
                that.addClass('wopb-active');
            },
            complete:function() {},
            error: function(xhr) {
                console.log('Error occured.please try again' + xhr.statusText + xhr.responseText );
            },
        });
    });


    // ------------------------
    // Quick Add to Quickview Button
    // ------------------------
    $(document).on('click', '.wopb-quickview-btn', function(e){
        e.preventDefault();
        const _modal = $('.wopb-modal-wrap');
        const _postId = $(this).data('postid');
        const _postList = $(this).data('list');
        if(_postId){
            $.ajax({
                url: wopb_data.ajax,
                type: 'POST',
                data: { 
                    action: 'wopb_quickview', 
                    postid: _postId,
                    postList: _postList,
                    wpnonce: wopb_data.security
                },
                beforeSend: function() {
                    _modal.find('.wopb-modal-body').html('');
                    _modal.addClass('active');
                    _modal.find('.wopb-modal-loading').addClass('active');
                },
                success: function(data) {
                    _modal.find('.wopb-modal-body').html(data);
                    const width = $(window).width()-40;
                    if (width <= 992) { 
                        _modal.find('.wopb-quick-view-image').css('width', width);
                    }
                    slickSliderInit();
                },
                complete:function() {
                    _modal.find('.wopb-modal-loading').removeClass('active');
                },
                error: function(xhr) {
                    console.log('Error occured.please try again' + xhr.statusText + xhr.responseText );
                },
            });
        }
    });

    $(window).on('resize', function() {
        var win = $(this);
        const _modal = $('.wopb-modal-wrap');
        if (_modal.hasClass('active')){
            if (win.width() >= 992) { 
                _modal.find('.wopb-quick-view-image').removeAttr('style');
            } else {
                _modal.find('.wopb-quick-view-image').css('width', _modal.find('.wopb-quick-view-modal').width());
            }
        }
    });


    // ------------------------
    // Wishlist Modal Close
    // ------------------------
    $(document).on( 'click', '.wopb-modal-wrap', function (e) { // Outside Click
        e.preventDefault();
        if (
			!$(e.target).hasClass('wopb-wishlist-remove') && 
			$(e.target).parents('.wopb-modal-body').length === 0 && 
			$(e.target).parents('.wopb-quick-view-navigation').length === 0 ) {
            	$('.wopb-modal-wrap').removeClass('active');
        }
    });
    $(document).on('click', '.wopb-modal-close', function(e){ // Close Button
        e.preventDefault();
        $(this).closest('.wopb-modal-wrap').removeClass('active');
    });
    document.addEventListener('keydown', function(e) { // ESC Keydown Close
        if(e.keyCode === 27){
            $('.wopb-modal-wrap').removeClass('active');
        }
	});



    // ------------------------
    // Quick Add to Cart Quantity
    // ------------------------
    $(document).on('change', '.wopb-add-to-cart-quantity', function(e){
        e.preventDefault();
        let _val = $(this).val();
        let max = $(this).attr('max')
        const selector = $(this).closest('.wopb-add-to-cart').find('.add_to_cart_button');
        if ( typeof max !== typeof undefined ) {
            max = parseInt(max);
            const min = parseInt($(this).attr('min'));
            if ($(this).val() > max) {
                _val = max;
            } else if ($(this).val() < min) {
                _val = min;
            }
        }
        $(this).val(_val);
        selector.val(_val);
        selector.attr('data-quantity', _val);
    });

    // ------------------------
    // Quick Add to Cart Plus
    // ------------------------
    $(document).on('click', '.wopb-add-to-cart-plus', function(e){
        e.preventDefault();
        const parents = $(this).closest('.wopb-add-to-cart');
        const parentQuantity = parents.find('.wopb-add-to-cart-quantity');
        let max = parentQuantity.attr('max');
        let _val = parseInt(parentQuantity.val());
        if ( typeof max !== typeof undefined ) {
            if ( _val < parseInt(max) ) {
                _val = _val + 1;
            }else{
                $(this).addClass('disable');
            }
        } else {
            _val = _val + 1;
        }
        parents.find('.add_to_cart_button').attr('data-quantity', _val );
        parentQuantity.val( _val );
        $('.wopb-add-to-cart-minus').removeClass('disable');
    });

    // ------------------------
    // Quick Add to Cart Minus
    // ------------------------
    $(document).on('click', '.wopb-add-to-cart-minus', function(e){
        e.preventDefault();
        const parents = $(this).closest('.wopb-add-to-cart');
        const parentQuantity = parents.find('.wopb-add-to-cart-quantity');
        let _val = parseInt(parentQuantity.val());
        if ( _val >= 2 ) {
            _val = _val - 1;
        } else {
            $(this).addClass('disable');
        }
        parents.find('.add_to_cart_button').attr('data-quantity', _val );
        parentQuantity.val( _val );
        $('.wopb-add-to-cart-plus').removeClass('disable');
    });

    // ------------------------
    // Gallery Slick Slider
    // ------------------------
    function slickSliderInit() {
        $('.quickview-slider').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 1,
            adaptiveHeight: true
        });
    }

    // ------------------------
    // Cart Redirect URL
    // ------------------------
    $(document).on('click', '.wopb-cart-btn', function(e) {
        e.preventDefault();
        const that = $(this);
        if (that.is('[data-redirect]')) {
            setTimeout(function(){ window.location.href = that.data('redirect'); }, 2000);
        }
    });
        
/*
    if ($('.wopb-tooltip-text-top').length > 0) {
        $('.wopb-tooltip-text-top').each(function(i, obj) {
            let html = $(obj).html()
            if (html.indexOf('span') >= 0 ) {
                const itm1 = $(obj).find('span').eq(0)
                const itm2 = $(obj).find('span').eq(1)
                itm1.parents('span').css('left', -1 * (itm1.text().length * 4) + 'px');
                itm2.parents('span').css('left', -1 * (itm2.text().length * 4) + 'px');
            } else {
                $(obj).css('left', -1 * ($(obj).text().length * 4) + 'px');
            }
        });
    }
*/

})( jQuery );