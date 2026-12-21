# # TimeTrackingClockEntryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Identifier for the clock entry. | [optional]
**employee_id** | **int** | The employee who owns the entry. | [optional]
**timesheet_id** | **int** | The timesheet (pay period) this entry rolls up to. | [optional]
**date** | **\DateTime** | Calendar date the entry is attributed to (in the entry&#39;s timezone). | [optional]
**start** | **\DateTime** | Clock-in timestamp, ISO 8601 with the offset of the entry&#39;s timezone. | [optional]
**end** | **\DateTime** | Clock-out timestamp. Null while the employee is actively clocked in. | [optional]
**timezone** | **string** | IANA timezone name under which start / end were recorded. | [optional]
**hours** | **float** | Computed elapsed hours between start and end. Zero while the entry is open. | [optional]
**note** | **string** | Free-text note attached to the entry. | [optional]
**project_id** | **int** | Project the time was logged against. | [optional]
**task_id** | **int** | Task within the project. | [optional]
**clock_in_location** | [**\BhrSdk\Model\TimeTrackingClockEntryLocationV1**](TimeTrackingClockEntryLocationV1.md) | Geolocation captured at clock-in. Null when geolocation is disabled or none was captured. | [optional]
**clock_out_location** | [**\BhrSdk\Model\TimeTrackingClockEntryLocationV1**](TimeTrackingClockEntryLocationV1.md) | Geolocation captured at clock-out. Null while the entry is open or when geolocation is disabled. | [optional]
**scheduling_shift_id** | **string** | The scheduled shift this entry was worked against. | [optional]
**start_source** | **string** | How start was set: USER or SYSTEM. Read-only; server-set. | [optional]
**end_source** | **string** | How end was set: USER or SYSTEM. Read-only; server-set. | [optional]
**clocked_in_by** | **int** | The employee id of the actor who recorded clock-in. Differs from employeeId on proxy clock-in. Null when the actor is not an employee. | [optional]
**clocked_out_by** | **int** | The employee id of the actor who recorded clock-out. Null when the actor is not an employee. | [optional]
**created_at** | **\DateTime** | When the entry was created. | [optional]
**updated_at** | **\DateTime** | When the entry was last modified. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
