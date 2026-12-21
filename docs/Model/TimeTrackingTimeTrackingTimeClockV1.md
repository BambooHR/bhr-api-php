# # TimeTrackingTimeTrackingTimeClockV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique identifier for the time clock. | [optional] [readonly]
**name** | **string** | The name of the time clock. | [optional]
**serial_number** | **string** | The manufacturer serial number of the device. | [optional] [readonly]
**type** | **string** | The hardware model of the time clock. | [optional] [readonly]
**online** | **bool** | Whether the device is reachable. Null when device status is temporarily unavailable. | [optional] [readonly]
**config_online** | **bool** | Whether the device is receiving configuration updates. Null when device status is temporarily unavailable. | [optional] [readonly]
**data_online** | **bool** | Whether the device is sending clock data. Null when device status is temporarily unavailable. | [optional] [readonly]
**firmware_online** | **bool** | Whether the device is receiving firmware updates. Null when device status is temporarily unavailable. | [optional] [readonly]
**timezone** | **string** | IANA timezone name the device records clock entries in. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
