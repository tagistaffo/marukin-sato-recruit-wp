/**
 * entry form js
 */


$(function () {
	$('#Entry .attachment .wpcf7-file').change(function () {

		var val = $(this).val();

		var path = val.replace(/\\/g, '/');
		var match = path.lastIndexOf('/');

		var thisinput = $(this).parent().next();

		thisinput.val(match !== -1 ? val.substring(match + 1) : val);

	});

	$('#Entry .attachment .filename').bind('keyup, keydown, keypress', function () {
		return false;
	});

	$('#Entry .attachment .filename, #Entry .attachment .attachment_file_ol').click(function () {

		$(this).siblings('.wpcf7-form-control-wrap').find('.wpcf7-file').trigger('click');

	});

});


/**
 * load job detail
 */

$(function () {

	var list = $('[id^=\'job-lists\']');

	var occupation = $('input[name="your-occupation"]');


	list.find('.tab-link').on('click', function (e) {

		//var thistarget = e.target;

		//var job_description = $('.job_description');

		//console.log();

		$(this).parents('.tab-job-lists').find('li').removeClass('active');

		$(this).parent().addClass('active');

		$.ajax({
			type: 'POST',
			dataType: 'json',
			url: entry_form_config.admin_ajax_url,
			data: {
				'action': 'ajax_load_job_detail',
				'secure': entry_form_config.secure,
				'jobid': e.target.dataset.jobId
			},
			success: function (response, text, jqXHR) {

				//				console.log(response);

				$('#job_desctiption_' + response.job_cat_id).text(response.job_description);

				occupation.val('【' + response.job_cat + '】' + response.job_title);

			}
		});

		e.preventDefault();

	});

	var cats = $('#job_cat');

	cats.find('.tab-cat').on('click', function (e) {

		//console.log(e.target.text);

		var jobcat = e.target.dataset.jobCat;

		var jobcat_name = e.target.text;

		cats.find('.tab-cat').removeClass('select');

		$(this).addClass('select');

		$('.tab-job-lists').not('#job-lists-' + jobcat).attr('data-tab', 'hide');

		$('#job-lists-' + jobcat).attr('data-tab', 'show');

		var tabli = $('#job-lists-' + jobcat).find('li.active');

		//console.log(tabli.text());

		if (tabli) {

			//	var activetab = tabli.hasClass('.active');

			//console.log(activetab);

			occupation.val('【' + jobcat_name + '】' + tabli.text());

		}

		return false;

	});

});

let body = document.body;

document.addEventListener('wpcf7submit', function (event) {

	switch (event.detail.status) {

		case 'wpcf7c_confirmed':

			// 確認画面遷移時の処理

			body.id = 'EntryConform';

			entry_set_body_class('entry_conform');

			break;

		case 'mail_sent':

			// メール送信完了時の処理

			body.id = 'EntryThanks';

			entry_set_body_class('entry_thanks');

			break;

		case 'validation_failed':

			body.id = 'EntryError';

			entry_set_body_class('entry_error');

			break;
	}
}, false);


document.addEventListener('wpcf7invalid', function (event) {

	const errorfields = event.detail.apiResponse.invalidFields;

	const errorlist = [];

	const error_message = document.getElementsByClassName('error-message')[0];

	const childlist = error_message.querySelectorAll('div.error-message > p.error-text');

	$('html,body').animate({
		scrollTop: $('#wpcf7-f108-p64-o1').offset().top
	}, 1000, 'swing');

	error_message.classList.remove('hide');

	//console.log(childlist.length);

	if (childlist.length) {

		setTimeout(function () {

			for (var i = 0; i < childlist.length; i++) {

				childlist[i].parentNode.removeChild(childlist[i]);
				console.log(childlist[i]);

			}

		}, 500);

	}

	for (const property in errorfields) {

		let thisclass = document.querySelectorAll(errorfields[property].into);

		const getlabel = thisclass[0].parentNode.previousElementSibling.textContent;

		//const thislabel = getlabel.slice(0, -2);

		errorlist.push(getlabel);

	}

	for (const detail in errorlist) {

		const error_elem = document.createElement('p');

		error_elem.className = 'error-text';

		const emphasis = document.createElement("span");
		const typing = document.createElement("span");

		emphasis.className = 'emphasis';
		typing.className = 'typing';

		emphasis.innerHTML = errorlist[detail].replace('必須', '');
		typing.innerHTML = 'を入力して下さい';

		error_elem.appendChild(emphasis);
		error_elem.appendChild(typing);

		error_message.appendChild(error_elem);

	}

}, false);



function entry_set_body_class($bodyclass) {

	body.classList.remove('entry', 'entry_conform', 'entry_thanks', 'entry_error');

	body.classList.add($bodyclass);

}

document.addEventListener('wpcf7mailsent', function (event) {

	location = entry_form_config.thanks_url;

}, false);

if (document.getElementById('back_step1')) {

	document.getElementById('back_step1').addEventListener('click', function () {
		// click event

		body.id = 'Entry';

	}, false);

}