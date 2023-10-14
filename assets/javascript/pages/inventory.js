'use strict';


var getMembersAll = {
  init: function init() {

    this.bindUIActions();
  },
  bindUIActions: function bindUIActions() {

    // event handlers
    this.table = this.handleDataTables();
    this.handleSearchRecords();
    this.handleSelecter();
    this.handleClearSelected();

    // add buttons

  },
  handleDataTables: function handleDataTables() {
    return $('#myTable').DataTable({
      dom: '<\'text-muted\'Bi>\n        <\'table-responsive\'tr>\n        <\'mt-4\'p>',
      buttons: [],
      language: {
        zeroRecords: "No records found.",
        paginate: {
          previous: '<i class="fa fa-lg fa-angle-left"></i>',
          next: '<i class="fa fa-lg fa-angle-right"></i>'
        }
        
      },

      autoWidth: false,
         ajax: 'www/get/GETALLBOOKSR',
      deferRender: true,
      order: [[7, 'asc']], 
      columns: [
        { data: 'MemberID',  className: 'align-middle'}, 
        { data: 'Name',  className: 'align-middle'},
        { data: 'AcessionNo',  className: 'align-middle'},
        { data: 'Copies',  className: 'align-middle'},
        { data: 'Title',  className: 'align-middle'},
        {data:'CallNum1', className:'align-middle'},
        {data:'CallNum2', className:'align-middle'},
        { data: 'Author',  className: 'align-middle'},
        {data: 'SubjectID', className: 'align-middle'},
        { data: 'Location',  className: 'align-middle'},
        { data: 'DateBorrowed',  className: 'align-middle'},
        { data: 'DueDate',  className: 'align-middle'},
        {data:'DateReturned', className:'align-middle'},
        { data: 'TimeBorrowed',  className: 'align-middle'},
        { data: 'DueTime',  className: 'align-middle'},
        { data: 'TimeReturned',  className: 'align-middle'},
        { data: 'Purpose',  className: 'align-middle'},
        { data: 'Fine',  className: 'align-middle'},
        { data: 'Paid',  className: 'align-middle'}
      ],

      columnDefs: [{

        targets: 14,
        render: function(data, type, row, meta) {
      // Create a Date object from the time string
const date = new Date(row.DueTime);

// Get the hours, minutes, and seconds from the Date object
const hours = date.getHours();
const minutes = date.getMinutes();
const seconds = date.getSeconds();

// Determine if it's AM or PM
const period = hours >= 12 ? "PM" : "AM";

// Convert hours to 12-hour format
const hours12 = hours % 12 || 12;

// Create a formatted time string in 12-hour format
const formattedTime = `${hours12}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')} ${period}`;

          return '<span id="' + row.id + '" name="Fine" class="">' + formattedTime+'</span>';
        }
      },{

        targets: 13,
        render: function(data, type, row, meta) {
      // Create a Date object from the time string
const date = new Date(row.TimeBorrowed);

// Get the hours, minutes, and seconds from the Date object
const hours = date.getHours();
const minutes = date.getMinutes();
const seconds = date.getSeconds();

// Determine if it's AM or PM
const period = hours >= 12 ? "PM" : "AM";

// Convert hours to 12-hour format
const hours12 = hours % 12 || 12;

// Create a formatted time string in 12-hour format
const formattedTime = `${hours12}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')} ${period}`;

          return '<span id="' + row.id + '" name="Fine" class="">' + formattedTime+'</span>';
        }
      },{

        targets: 15,
        render: function(data, type, row, meta) {
      // Create a Date object from the time string
const date = new Date(row.TimeReturned);

// Get the hours, minutes, and seconds from the Date object
const hours = date.getHours();
const minutes = date.getMinutes();
const seconds = date.getSeconds();

// Determine if it's AM or PM
const period = hours >= 12 ? "PM" : "AM";

// Convert hours to 12-hour format
const hours12 = hours % 12 || 12;

// Create a formatted time string in 12-hour format
const formattedTime = `${hours12}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')} ${period}`;

          return '<span id="' + row.id + '" name="Fine" class="">' + formattedTime+'</span>';
        }
      },{

        targets: 17,
        render: function(data, type, row, meta) {
      
          return '<span id="' + row.id + '" name="Fine" class="">₱' + parseInt(row.Fine, 10)+'</span>';
        }
      },{

        targets: 18,
        render: function(data, type, row, meta) {
          var checked = row.Paid == 1 ? 'checked' : '';
          var disabled = '';
          return '<span id="' + row.id + '" name="paid" class=""><input type="checkbox" class="paid" value="' + row.Paid + '" ' + checked + ' ' + disabled + ' style="background-color: #ddd;"></span>';
        }
      }]

         
    });
  },
  handleSearchRecords: function handleSearchRecords() {
    var self = this;

    $('#table-search, #filterBy').on('keyup change focus', function (e) {
      var filterBy = $('#filterBy').val();
      var hasFilter = filterBy !== '';
      var value = $('#table-search').val();

      // clear selected rows
      if (value.length && (e.type === 'keyup' || e.type === 'change')) {
        self.clearSelectedRows();
      }

      // reset search term
      self.table.search('').columns().search('').draw();

      if (hasFilter) {
        self.table.columns(filterBy).search(value).draw();
      } else {
        self.table.search(value).draw();
      }
    });
  },
  handleSelecter: function handleSelecter() {
    var self = this;

    $(document).on('change', '#check-handle', function () {
      var isChecked = $(this).prop('checked');
      $('input[name="selectedRow[]"]').prop('checked', isChecked);

      // get info
      self.getSelectedInfo();
    }).on('change', 'input[name="selectedRow[]"]', function () {
      var $selectors = $('input[name="selectedRow[]"]');
      var $selectedRow = $('input[name="selectedRow[]"]:checked').length;
      var prop = $selectedRow === $selectors.length ? 'checked' : 'indeterminate';

      // reset props
      $('#check-handle').prop('indeterminate', false).prop('checked', false);

      if ($selectedRow) {
        $('#check-handle').prop(prop, true);
      }

      // get info
      self.getSelectedInfo();
    });
  },
  handleClearSelected: function handleClearSelected() {
    var self = this;
    // clear selected rows
    $('#myTable').on('page.dt', function () {
      self.clearSelectedRows();
    });
    $('#clear-search').on('click', function () {
      self.clearSelectedRows();
    });
  },
  getSelectedInfo: function getSelectedInfo() {
    var $selectedRow = $('input[name="selectedRow[]"]:checked').length;
    var $info = $('.thead-btn');
    var $badge = $('<span/>').addClass('selected-row-info text-muted pl-1').text($selectedRow + ' selected');
    // remove existing info
    $('.selected-row-info').remove();
    // add current info
    if ($selectedRow) {
      $info.prepend($badge);
    }
  },
  clearSelectedRows: function clearSelectedRows() {
    $('#check-handle').prop('indeterminate', false).prop('checked', false).trigger('change');
  }
};

getMembersAll.init();
