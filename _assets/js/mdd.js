/*******************************
(jQuery)メガドロップメニュー
*******************************/
$(document).ready(function () {
    if ($(".SP").css("display") === "block") {

    } else {
        $('body').append('<div id="g_navoverlay"></div>');
        var $mdd_nav = $('.gnav.lv1');
        var $mdd_nav_items = $mdd_nav.children('li.dp');
        var $mdd_overlay = $('#g_navoverlay');
        $mdd_nav_items.bind('mouseenter', function () {
            var $this = $(this);
            $this.addClass('slided selected');
            $this.children('div').css('z-index', '9999').stop(true, true).slideDown(150, function () {
                $mdd_nav_items.not('.slided').children('div').hide();
                $this.removeClass('slided');
            });
        }).bind('mouseleave', function () {
            var $this = $(this);
            $this.removeClass('selected').children('div').css('z-index', '1');
            $mdd_nav_items.children('div').hide();
        });
        $mdd_nav.bind('mouseenter', function () {
            var $this = $(this);
            //            $mdd_overlay.stop(true,true).fadeTo(150, 0.2);
            $this.addClass('hovered');
        }).bind('mouseleave', function () {
            var $this = $(this);
            $this.removeClass('hovered');
            //            $mdd_overlay.stop(true,true).fadeTo(150, 0);
            $mdd_nav_items.children('div').hide();
            $mdd_overlay.hide();
        })
    }
});
////////////////////////////////////////
//　slick
////////////////////////////////////////
if ($(window).width() > 769) {
    $('.slick').slick({
        dots: false,
        infinite: true,
        autoplay: true,
        speed: 1000,
        slidesToShow: 4,
//        centerMode: true,
        variableWidth: true,
        prevArrow: '<button class="arrow_prev"></button>',
        nextArrow: '<button class="arrow_next"></button>'
    });
}
////////////////////////////////////////
//　ajaxzip3
////////////////////////////////////////
//$(function () {
//    $('.ajaxzip3_01').on('click', function () {
//        //                console.log("クリック");
//        AjaxZip3.zip2addr('zip_01', 'addr1_01', 'addr1_01', 'addr1_01', '', '', false);
//        //成功時に実行する処理
//        AjaxZip3.onSuccess = function () {
//            $('input[name=addr2_01]').focus();
//        };
//        //失敗時に実行する処理
//        AjaxZip3.onFailure = function () {
//            alert('郵便番号に該当する住所が見つかりません');
//        };
//        return false;
//    });
//});
//$(function () {
//    $('.ajaxzip3_02').on('click', function () {
//        //                console.log("クリック");
//        AjaxZip3.zip2addr('zip_02', 'addr1_02', 'addr1_02', 'addr1_02', '', '', false);
//        //成功時に実行する処理
//        AjaxZip3.onSuccess = function () {
//            $('input[name=addr2_02]').focus();
//        };
//        //失敗時に実行する処理
//        AjaxZip3.onFailure = function () {
//            alert('郵便番号に該当する住所が見つかりません');
//        };
//        return false;
//    });
//});
//$(function () {
//    $('.ajaxzip3_03').on('click', function () {
//        //                console.log("クリック");
//        AjaxZip3.zip2addr('zip_03', 'addr1_02', 'addr1_03', 'addr1_03', '', '', false);
//        //成功時に実行する処理
//        AjaxZip3.onSuccess = function () {
//            $('input[name=addr2_03]').focus();
//        };
//        //失敗時に実行する処理
//        AjaxZip3.onFailure = function () {
//            alert('郵便番号に該当する住所が見つかりません');
//        };
//        return false;
//    });
//});
////////////////////////////////////////
//　entry  /  fileuplpader decolation
////////////////////////////////////////
//$(function() {
//     $('.files').css({
//         'position': 'absolute',
//         'top': '-9999px'
//     }).change(function() {
//         var val = $(this).val();
//         var path = val.replace(/\\/g, '/');
//         var match = path.lastIndexOf('/');
//    $('.filename').css("display","inline-block");
//         $('.filename').val(match !== -1 ? val.substring(match + 1) : val);
//     });
//     $('.filename').bind('keyup, keydown, keypress', function() {
//         return false;
//     });
//     $('.js_run_attachment').click(function() {
//         var targetClassName = '.' + $(this).data('target_class');
//         $(targetClassName).trigger('click');
//     });
// });




