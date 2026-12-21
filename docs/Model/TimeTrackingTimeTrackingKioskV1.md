# # TimeTrackingTimeTrackingKioskV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique identifier for the time tracking kiosk. | [optional] [readonly]
**name** | **string** | The name of the kiosk. | [optional]
**last_used** | **\DateTime** | ISO 8601 timestamp when the kiosk last recorded a clock entry. Null when the kiosk has never been used. | [optional] [readonly]
**created_at** | **\DateTime** | ISO 8601 timestamp when the kiosk was created. | [optional] [readonly]
**updated_at** | **\DateTime** | ISO 8601 timestamp when the kiosk was last updated. Null when the kiosk has never been updated. | [optional] [readonly]
**deleted_at** | **\DateTime** | ISO 8601 timestamp when the kiosk was deleted. Null for active kiosks. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
