# # TimeTrackingCreateOrUpdateTimeTrackingBreakWithoutPolicyV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique identifier of the break. If not included, a new break will be created. | [optional]
**name** | **string** | The name of the break | [optional]
**paid** | **bool** | Whether the break is paid | [optional]
**duration** | **int** | Duration of the break in minutes | [optional]
**availability_type** | **string** | When the break is available to be taken | [optional]
**availability_min_hours_worked** | **float** | Minimum hours that must be worked before the break can be taken | [optional]
**availability_max_hours_worked** | **float** | Maximum hours that can be worked before the break must be taken | [optional]
**availability_start_time** | **string** | Earliest time the break can be taken (HH:MM format) | [optional]
**availability_end_time** | **string** | Latest time the break can be taken (HH:MM format) | [optional]
**recording** | **string** | How this break&#39;s time is recorded. Any caller with break-edit permission can set it. For a new break, omitting it stores EMPLOYEE_CLOCKS. On an existing break, omitting it preserves its current recording. AUTOMATIC is accepted only when the break&#39;s availabilityType is time_of_day or hours_worked; AUTOMATIC on an anytime break is rejected with a validation error. NOT_RECORDED is rejected with a validation error while automatic breaks are enabled. While they are not enabled, a sent recording is ignored: a new break stores EMPLOYEE_CLOCKS and an existing break keeps its current recording, except an anytime break stored as AUTOMATIC, which is stored as EMPLOYEE_CLOCKS. The automatic key is not read. | [optional]
**type** | **string** | The kind of break for Meal &amp; Rest Break Attestation. Absent keeps an existing break&#39;s stored type and stores UNASSIGNED for a new one. Ignored on input when the TIME_MEAL_REST_ATTESTATION release toggle is off for the company. | [optional]
**can_start_after** | **float** | Pay band minimum. Accepted for round-tripping but not saved by this endpoint (see the endpoint description). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
