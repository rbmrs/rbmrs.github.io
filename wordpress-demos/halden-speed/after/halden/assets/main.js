// Arrow buttons for the photo strip. Swiping and scrolling work without this.
document.querySelectorAll('.slides__nav button').forEach(function (button) {
	button.addEventListener('click', function () {
		var track = document.querySelector('.slides__track');
		track.scrollBy({ left: Number(button.dataset.step) * track.clientWidth });
	});
});
