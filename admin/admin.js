document.addEventListener('DOMContentLoaded', function () {
  var addBtn = document.getElementById('add-faq-row');
  var rows = document.getElementById('faq-rows');
  if (addBtn && rows) {
    addBtn.addEventListener('click', function () {
      var row = document.createElement('div');
      row.className = 'admin-faq-row';
      row.innerHTML = '<input type="text" name="faq_question[]" placeholder="Question">' +
        '<textarea name="faq_answer[]" placeholder="Answer" rows="2"></textarea>';
      rows.appendChild(row);
    });
  }
});
