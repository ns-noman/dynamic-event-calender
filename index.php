<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Event Calendar in HTML & PHP</title>
    <!-- FullCalendar CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet" />
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <!-- Moment.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
    <!-- FullCalendar JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>
    <!-- Bootstrap CSS & JS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"/>
	
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-12">
            <h5 class="text-center">Dynamic Event Calendar in HTML & PHP</h5>
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="event_entry_modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Add New Event</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="event_name">Event Name</label>
                    <input type="text" id="event_name" class="form-control" placeholder="Enter event name">
                </div>
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="event_start_date">Start Date</label>
                        <input type="date" id="event_start_date" class="form-control">
                    </div>
                    <div class="form-group col-sm-6">
                        <label for="event_end_date">End Date</label>
                        <input type="date" id="event_end_date" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="save_event()">Save Event</button>
            </div>
        </div>
    </div>
</div>

<script>
var calendar;

$(document).ready(function() {
    // Initialize calendar
    calendar = $('#calendar').fullCalendar({
        defaultView: 'month',
        editable: true,
        selectable: true,
        selectHelper: true,
        select: function(start, end) {
            $('#event_start_date').val(moment(start).format('YYYY-MM-DD'));
            $('#event_end_date').val(moment(end).format('YYYY-MM-DD'));
            $('#event_entry_modal').modal('show');
        },
        eventRender: function(event, element) {
            element.bind('click', function() {
                alert("Event ID: " + event.event_id);
            });
        }
    });

    // Load events from server
    display_events();
});

// Load events dynamically
function display_events() {
    $.ajax({
        url: 'display_event.php',
        dataType: 'json',
        success: function(response) {
            if(response.data) {
                var events = [];
                $.each(response.data, function(i, item) {
                    events.push({
                        event_id: item.event_id,
                        title: item.title,
                        start: item.start,
                        end: item.end,
                        color: item.color || '#3788d8',
                        url: item.url || ''
                    });
                });
                calendar.fullCalendar('removeEvents');
                calendar.fullCalendar('addEventSource', events);
            }
        },
        error: function(xhr) {
            console.error('AJAX Error: ' + xhr.statusText);
        }
    });
}

// Save new event
function save_event() {
    var event_name = $("#event_name").val();
    var event_start_date = $("#event_start_date").val();
    var event_end_date = $("#event_end_date").val();

    if(!event_name || !event_start_date || !event_end_date) {
        alert("Please enter all required details.");
        return false;
    }

    $.ajax({
        url: "save_event.php",
        type: "POST",
        dataType: 'json',
        data: {
            event_name: event_name,
            event_start_date: event_start_date,
            event_end_date: event_end_date
        },
        success: function(response) {
            $('#event_entry_modal').modal('hide');
            // Clear modal inputs
            $('#event_name').val('');
            $('#event_start_date').val('');
            $('#event_end_date').val('');
            if(response.status) {
                alert(response.msg);
                display_events();
            } else {
                alert(response.msg);
            }
        },
        error: function(xhr) {
            alert("AJAX Error: " + xhr.statusText);
        }
    });
}
</script>
</body>
</html>
