# Black-Box Testing – Eventure

## 1. Introduction

Black-box testing evaluates Eventure by checking the system's functionality and outputs without examining its internal source code.

## 2. Test Cases

| No. | Feature | Test Scenario | Expected Result | Actual Result |
|---|---|---|---|---|
| 1 | Registration | Register with valid information | Account is created successfully | Passed |
| 2 | Login | Log in with valid credentials | User is authenticated successfully | Passed |
| 3 | Event Validation | Create an event with a past date | System rejects the event | Passed |
| 4 | Event Validation | Create an event with a valid future date | Event is created successfully | Passed |
| 5 | Event Category | Submit an invalid category | System rejects the category | Passed |
| 6 | Booking | Book more tickets than available | System rejects the booking | Passed |
| 7 | Booking | Attempt to book a past event | System rejects the booking | Passed |
| 8 | Payment | Complete a valid payment | Payment is recorded and booking is confirmed | Passed |
| 9 | Payment | Attempt duplicate payment | System rejects the duplicate payment | Passed |

## 3. Conclusion

The tested Eventure functionalities produced the expected results. The system successfully processed valid operations and rejected invalid inputs, helping ensure the reliability of its main features.