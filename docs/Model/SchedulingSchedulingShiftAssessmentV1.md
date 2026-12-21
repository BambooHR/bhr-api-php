# # SchedulingSchedulingShiftAssessmentV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique ID of this assessment. | [readonly]
**shift_id** | **string** | The ID of the shift this assessment is for. Null for unscheduled-work assessments. | [optional]
**employee_id** | **int** | The ID of the employee this assessment is for. |
**date** | **\DateTime** | The date of the shift or clock entry in the local timezone of the shift. |
**result** | **string** | The assessment result. |
**violations** | [**\BhrSdk\Model\SchedulingSchedulingShiftAssessmentViolationV1[]**](SchedulingSchedulingShiftAssessmentViolationV1.md) | The violations associated with this assessment. |
**created_at** | **\DateTime** | UTC timestamp when the assessment was created. | [optional] [readonly]
**updated_at** | **\DateTime** | UTC timestamp when the assessment was last updated. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
