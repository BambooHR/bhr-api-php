# # ClockEntryCreateClockEntryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**employee_id** | **int** | The employee the clock entry belongs to. |
**start** | **\DateTime** | Clock-in timestamp (ISO 8601). |
**end** | **\DateTime** | Clock-out timestamp (ISO 8601). Must be after start and on the same calendar day as start in the given timezone; an end of exactly 00:00 the next day is rejected. |
**timezone** | **string** | IANA timezone identifier the times are recorded under. |
**note** | **string** | Free-text note attached to the entry. | [optional]
**project_id** | **int** | Project the time was logged against. | [optional]
**task_id** | **int** | Task within the project. | [optional]
**clock_in_location** | [**\BhrSdk\Model\ClockEntryClockEntryLocationInputV1**](ClockEntryClockEntryLocationInputV1.md) | Geolocation captured at clock-in. | [optional]
**clock_out_location** | [**\BhrSdk\Model\ClockEntryClockEntryLocationInputV1**](ClockEntryClockEntryLocationInputV1.md) | Geolocation captured at clock-out. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
