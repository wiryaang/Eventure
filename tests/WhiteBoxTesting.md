# White-Box Testing – Eventure

## 1. Introduction

White-box testing examines the internal code structure and logic of Eventure to verify that conditions, database operations, and control flows work correctly.

## 2. Code Testing

| No. | Component | Internal Logic Tested | Expected Result |
|---|---|---|---|
| 1 | AuthController | Password verification and session authentication | Only users with valid credentials can log in |
| 2 | AuthController | Input validation during registration | Invalid or incomplete information is rejected |
| 3 | EventController | Event date and required-field validation | Invalid event information is rejected |
| 4 | EventController | Category validation against the database | Events can only use existing categories |
| 5 | BookingController | Login and booking input checks | Unauthorized or invalid booking requests are rejected |
| 6 | Booking Model | Database transaction and ticket availability checks | Ticket quantities cannot become negative or exceed available stock |
| 7 | Payment Model | Booking status and duplicate payment checks | Only pending bookings can be paid, and duplicate payments are prevented |
| 8 | Payment Model | Database transaction handling | Payment and booking updates are committed together or rolled back on failure |

## 3. Conclusion

White-box testing focused on the internal validation mechanisms, authentication controls, database transactions, and error-handling logic. These checks help prevent invalid operations and maintain data consistency throughout Eventure.