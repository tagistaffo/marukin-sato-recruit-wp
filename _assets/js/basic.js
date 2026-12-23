/*******************************
(jQuery)Viewport Extra /  幅320px表示の端末対応
*******************************/
new ViewportExtra(375);
/*******************************
(jQuery)IE系でのtransformバグを解消
*******************************/
$(document).ready(function(){
    $(window).on('load' , function() {
    $('body').removeClass('preload');
    });
});
/*******************************
(jQuery)SPハンバーガーメニュー展開時背景スクロールロック
*******************************/
//$(function(){
//  var state = false;
//  var scrollpos;
// 
//    if ($(window).width() < 769) {
//  $('.Toggle').on('click', function(){
//    if(state == false) {
//      scrollpos = $(window).scrollTop();
//      $('body').addClass('fixed').css({'top': -scrollpos});
////      $('.menu').addClass('open');
//      state = true;
//    } else {
//      $('body').removeClass('fixed').css({'top': 0});
//      window.scrollTo( 0 , scrollpos );
////      $('.menu').removeClass('open');
//      state = false;
//    }
//  });
// }
//});
/*******************************
(jQuery)アコーディオン
*******************************/
$(document).ready(function(){
//ヘッダーナビ
    if ($(window).width() < 769) {
    $('.gnav .dp span').click(function(){
        $(this).next('.mmd_box').slideToggle();
        $(this).toggleClass('open');
    });
//フッターナビ
    $('.f_nav ul span').click(function(){
        $(this).next('ul').slideToggle();
        $(this).toggleClass('open');
    });
    }
});
/*******************************
(jQuery)同意する
*******************************/
$(document).ready(function(){
  $('.form_box #btnsubmit').attr('disabled', 'disabled');
  $('.form_box #covenant1').click(function() {
    if ( $(this).prop('checked') == false ) {
      $('.form_box #btnsubmit').attr('disabled', 'disabled');
    } else {
      $('.form_box #btnsubmit').removeAttr('disabled');
    }
  });
});
/*******************************
(jQuery)タブ切り替え
*******************************/
$(function() {
            // ①タブをクリックしたら発動
            $('#Entry .tab li').click(function() {
                // ②クリックされたタブの順番を変数に格納
                var index = $('.tab li').index(this);
                // ③クリック済みタブのデザインを設定したcssのクラスを一旦削除
                $('#Entry .tab li').removeClass('active');
                // ④クリックされたタブにクリック済みデザインを適用する
                $(this).addClass('active');
                // ⑤コンテンツを一旦非表示にし、クリックされた順番のコンテンツのみを表示
                $('#Entry .area section').removeClass('show').eq(index).addClass('show');
            });
        });
/*******************************
(jQuery)文字数カット
*******************************/
$(document).ready(function(){
    var $setElm = $('.top #news_area dl dd a');
    var cutFigure = '31'; // カットする文字数
    var afterTxt = ' …'; // 文字カット後に表示するテキスト
 
    $setElm.each(function(){
        var textLength = $(this).text().length;
        var textTrim = $(this).text().substr(0,(cutFigure))
 
        if(cutFigure < textLength) {
            $(this).html(textTrim + afterTxt).css({visibility:'visible'});
        } else if(cutFigure >= textLength) {
            $(this).css({visibility:'visible'});
        }
    });
});
/*******************************
(jQuery)上に戻るボタン
*******************************/
$(document).ready(function(){
    $(".gotop").hide();
     // ↑ページトップボタンを非表示にする
    $(window).on("scroll", function() {
 
        if ($(this).scrollTop() > 100) {
            // ↑ スクロール位置が100よりも小さい場合に以下の処理をする
            $('.gotop').fadeIn();
            // ↑ (100より小さい時は)ページトップボタンをスライドダウン
        } else {
            $('.gotop').fadeOut();
            // ↑ それ以外の場合の場合はスライドアップする。
        }
         
    // フッター固定する
        scrollHeight = $(document).height();
        // ドキュメントの高さ
        scrollPosition = $(window).height() + $(window).scrollTop(); 
        //　ウィンドウの高さ+スクロールした高さ→　現在のトップからの位置
        footHeight = $("footer .basic_box").innerHeight()+16;
        footHeightSP = $("footer .basic_box").innerHeight()+16;
        // フッターの高さ
        if($(".SP").css("display") === "block"){
            if ( scrollHeight - scrollPosition  <= footHeightSP-63 ) {
                // 現在の下から位置が、フッターの高さの位置にはいったら
                //  ".gotop"のpositionをabsoluteに変更し、フッターの高さの位置にする
                    $(".gotop").css({
                        "position":"absolute",
                        "bottom": footHeightSP
                    });
                // 現在の下から位置が、フッターの高さの位置にはいったら
                //  ".gotop"のpositionをabsoluteに変更し、フッターの高さの位置にする
                    $(".gotop").css({
                        "position":"absolute",
                        "bottom": footHeightSP
                    });
            } else {
            // それ以外の場合は元のcssスタイルを指定
                $(".gotop").css({
                    "position":"fixed",
                    "bottom": "60px"
                });
            }
        }else{
            if ( scrollHeight - scrollPosition  <= footHeight-23 ) {
                // 現在の下から位置が、フッターの高さの位置にはいったら
                //  ".gotop"のpositionをabsoluteに変更し、フッターの高さの位置にする
                    $(".gotop").css({
                        "position":"absolute",
                        "bottom": footHeight
                    });

                // 現在の下から位置が、フッターの高さの位置にはいったら
                //  ".gotop"のpositionをabsoluteに変更し、フッターの高さの位置にする
                    $(".gotop").css({
                        "position":"absolute",
                        "bottom": footHeight
                    });
            } else {
            // それ以外の場合は元のcssスタイルを指定
                $(".gotop").css({
                    "position":"fixed",
                    "bottom": "30px"
                });
            }
        }
    });
 
    // トップへスムーススクロール
    $('.gotop a').click(function () {
        $('body,html').animate({
        scrollTop: 0
        }, 500);
        // ページのトップへ 500 のスピードでスクロールする
        return false;
     });
});
/*******************************
(jQuery)スムーズスクロール
*******************************/
$(document).ready(function(){
  // htmlとbody、どちらかスクロール可能な要素を取得
  function getFirstScrollable(selector){
    var $scrollable;

    $(selector).each(function(){
      var $this = $(this);
      if( $this.scrollTop() > 0 ){
        $scrollable = $this;
  //        return false;
      }else{
        $this.scrollTop(1);
        if( $this.scrollTop() > 0 ){
          $scrollable = $this;
  //          return false;
        }
        $this.scrollTop(0);
      }
    });
    return $scrollable;
  }
    
    
    // 別ページから遷移の際のアンカー位置を正常化
    $(document).ready(function(){
  //  $(window).on('load', function() {
      var headerHeight = 157;
      var url = $(location).attr('href');
      if($(".SP").css('display') == 'block'){
          if(url.indexOf("?id=") != -1){
            var id = url.split("?id=");
            var $target = $('#' + id[id.length - 1]);
            if($target.length){
              var pos = $target.offset().top-headerHeight;
                $("html, body").animate({scrollTop:pos}, 177);
            }
            }
      } else {
          if(url.indexOf("?id=") != -1){
            var id = url.split("?id=");
            var $target = $('#' + id[id.length - 1]);
            if($target.length){
              var pos = $target.offset().top-headerHeight;
                $("html, body").animate({scrollTop:pos}, 177);
            }
            }
      }
      });
  // スクロールに使用する要素・イベントを設定
  var $win = $(window),
      $doc = $(document),
      $scrollElement = getFirstScrollable("html,body"),
      mousewheel = "onwheel" in document ? "wheel" : "onmousewheel" in document ? "mousewheel" : "DOMMouseScroll";

  // aタグのクリック
  $doc.on("click", "a[href^='#']", function(e){
      if($(".SP").css('display') == 'block'){
          var $target = $(this.hash),
              top;
          if( $target.size() < 1 ) return false;
          top = $target.offset().top;
          top = Math.min(top, $doc.height() - $win.height());
          top -= 80;
          $doc.on(mousewheel, function(e){ e.preventDefault(); });
          $scrollElement.stop().animate({scrollTop: top}, 1000, "easeOutQuint", function(){
          $doc.off(mousewheel);
        });
        return false;
    } else {
          var $target = $(this.hash),
              top;

        // 指定した要素が存在しない場合は未処理とする
        if( $target.size() < 1 ) return false;

        // スクロール先の座標を調整する
        top = $target.offset().top;
        top = Math.min(top, $doc.height() - $win.height());
        //top -= $(ヘッダー).outerHeight();
        //top -= 50;
          top -= 0;
        // ウィールイベントをキャンセルしておく
        $doc.on(mousewheel, function(e){ e.preventDefault(); });

        // アニメーションの実行
        $scrollElement.stop().animate({scrollTop: top}, 1000, "easeOutQuint", function(){
          $doc.off(mousewheel);
        });

        return false;
    }
  });

});
/*******************************
 Jquery_inputフォーカス
*******************************/
jQuery(document).ready(function() {  
    jQuery('input[title]').each(function() {  
        if(jQuery(this).val() === '') {  
            jQuery(this).val(jQuery(this).attr('title'));   
        }  
          
        jQuery(this).focus(function() {  
            if(jQuery(this).val() == jQuery(this).attr('title')) {
                jQuery(this).val('').addClass('focused');
            }  
        });  
        jQuery(this).blur(function() {  
            if(jQuery(this).val() === '') {  
                jQuery(this).val(jQuery(this).attr('title')).removeClass('focused');
            }  
        });  
    });  
});
/*******************************
matchHeight
*******************************/
$(function(){
　　$('.matchHeight').matchHeight();
});

/*******************************
toggle
*******************************/
$('.Toggle').click(function() {
                $(this).toggleClass('active');
                if ($(this).hasClass('active')) {
                    $('.NavMenu').addClass('active');
                } else {
                    $('.NavMenu').removeClass('active');
                }
                $(".tg").toggle(function() {
                    $(".tg").css("transition", "ease-in-out")
                });
            });
/*******************************
nav内linkを押した際にナビを閉じる
*******************************/
$('.link').click(function() {
                $(".Toggle").toggleClass('active');
                $('.NavMenu').removeClass('active');
                $(".tg").toggle(function() {
                    $(".tg").css("transition", "ease-in-out");
                    //             $(".tg").toggleClass('active');
                });
            });
/*******************************
領域外をクリックで、NavMenuを閉じる
*******************************/
$(function () {
    if ($(window).width() > 769) {
    // ナビの範囲外のどこかをクリックしたときに発動
    $('main').on('click', function () {
        if ($('.NavMenu').hasClass('active')) {
            // ナビが表示されていたらcloseを実行
            $('.Toggle').trigger('click');
        } else {
            // ナビが非表示の場合は起動しない
            event.stopPropagation();
        }
    });
        }
});

/*******************************
(jQuery) 他ページ（gnav）より遷移後該当タブを開く
*******************************/
//$(window).load(function(){
//    //#以下を取得
//    var hash = location.hash;
//    //[#box～]であるか確認
//    hash = (hash.match(/^#tab\d+$/) || [])[0];
//    // さらに割り出し
//    var tabname = hash.slice(4);
//    var tabbar = tabname - 1;
//    //コンテンツをすべて非表示
//    $('.area > section').css('display','none');
//    //指定内容のみ表示
//    $('.area > section').eq(tabbar).fadeIn();
//    //タブをすべてoff
//    $('.tab .tab-item').removeClass('active');
//    //選択したタブのみon
//    $(".tab .tab-item").eq(tabbar).addClass('active');
//  });
/*******************************
 IE、Edgeでposition:fixedな要素がスクロール時にガタつく場合の対応策
*******************************/
 if(navigator.userAgent.match(/MSIE 10/i) || navigator.userAgent.match(/Trident\/7\./) || navigator.userAgent.match(/Edge\/12\./)) {
 $('body').on("mousewheel", function () {
 event.preventDefault();
 var wd = event.wheelDelta;
 var csp = window.pageYOffset;
 window.scrollTo(0, csp - wd);
 });
 }
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
