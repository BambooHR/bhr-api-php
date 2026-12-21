# # TimeTrackingUpdateClockEntryV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**start** | **\DateTime** | Updated clock-in timestamp (ISO 8601). | [optional]
**end** | **\DateTime** | Updated clock-out timestamp (ISO 8601). Null while the entry is open. Combined with the stored or updated start and timezone, it must fall on the same calendar day as start; an end of exactly 00:00 the next day is rejected. | [optional]
**timezone** | **string** | Updated IANA timezone identifier. | [optional]
**note** | **string** | Updated free-text note. | [optional]
**project_id** | **int** | Updated project association. Null to clear. | [optional]
**task_id** | **int** | Updated task association. Null to clear. | [optional]
**clock_in_location** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**clock_out_location** | **object** | Updated geolocation captured at clock-out. Send null to clear. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
