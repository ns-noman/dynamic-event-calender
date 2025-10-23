# 🗓️ Dynamic Event Calendar in HTML & PHP

A simple and dynamic **Event Calendar** built using **HTML, PHP, MySQL, jQuery, FullCalendar.js, and Bootstrap**.  
This project allows users to **view, add, and manage events dynamically** with real-time data updates from the database.

---

## 🚀 Features

✅ Interactive calendar interface using **FullCalendar.js**  
✅ Add new events through a **Bootstrap modal form**  
✅ Events are stored and retrieved dynamically using **AJAX**  
✅ **MySQL** database integration for persistent event storage  
✅ Supports **start and end date** for each event  
✅ Real-time event rendering without page reload  

---

## 🧰 Technologies Used

| Component | Technology |
|------------|-------------|
| **Frontend** | HTML5, CSS3, Bootstrap 4, jQuery |
| **Calendar Library** | FullCalendar.js (v3.9.0) |
| **Backend** | PHP (Core) |
| **Database** | MySQL |
| **AJAX Handling** | jQuery AJAX |

---

## 🏗️ Project Structure

```
project-folder/
│
├── index.php                 # Main calendar interface
├── save_event.php            # Handles event insertion into the database
├── display_event.php         # Fetches events from the database
├── database_connection.php   # Database connection file
└── README.md                 # Project documentation
```

---

## 🗄️ Database Setup

1. Create a MySQL database (e.g. `event_calendar`).
2. Run the following SQL to create the required table:

```sql
CREATE TABLE `calendar_event_masters` (
  `event_id` INT(11) NOT NULL AUTO_INCREMENT,
  `event_name` VARCHAR(255) NOT NULL,
  `event_start_date` DATE NOT NULL,
  `event_end_date` DATE NOT NULL,
  PRIMARY KEY (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

3. Update your database credentials in **`database_connection.php`**:
```php
<?php
$con = mysqli_connect("localhost", "root", "", "event_calendar");
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>
```

---

## ⚙️ How It Works

1. The **calendar** is initialized using FullCalendar.
2. When a user **selects a date range**, a modal appears to add a new event.
3. On saving:
   - The event details are sent to **`save_event.php`** via AJAX.
   - PHP inserts the event into the database.
4. The calendar automatically **refreshes and displays** the new event.
5. On page load, **`display_event.php`** fetches all events and renders them dynamically.

---

## 💻 Installation & Usage

1. Clone or download this repository.  
2. Place the files in your local server directory (e.g. `htdocs/event-calendar/`).  
3. Import the SQL table into your MySQL database.  
4. Update **`database_connection.php`** with your database credentials.  
5. Run the project in your browser:  
   ```
   http://localhost/event-calendar/index.php
   ```
6. Click on any date range to add new events.

---

## 🧩 Dependencies

- [FullCalendar 3.9.0](https://fullcalendar.io/)
- [jQuery 3.3.1](https://jquery.com/)
- [Moment.js 2.20.1](https://momentjs.com/)
- [Bootstrap 4.0.0](https://getbootstrap.com/)

---

## 🧠 Future Enhancements

- Edit and delete existing events  
- Add event color picker  
- View event details in modal  
- User authentication for private calendars  
- Support for recurring events  

---

## 📸 Demo Preview (Optional)

*(You can add a screenshot of your calendar here once available)*  
Example:
```
![Event Calendar Screenshot](screenshot.png)
```

---

## 👨‍💻 Author

**Nowab Shorif Noman**  
Web Application Developer | PHP | Laravel | JavaScript | MySQL  
📧 Email: [nsanoman@gmail.com](mailto:nsanoman@gmail.com)  
🌐 GitHub: [github.com/nowab-noman](https://github.com/)

---
