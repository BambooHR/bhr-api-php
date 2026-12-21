# # SchedulingSchedulingEvaluationCoverageV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ref** | **string** | Opaque reference to this entry within the evaluation, referenced by findings and decision reasons. |
**capability** | **string** | The check this entry records. An open-ended string. Known values: &#x60;ASSIGNMENT_OVERLAP&#x60;, &#x60;EMPLOYMENT_STATUS&#x60;. |
**subjects** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationSubjectV1[]**](SchedulingSchedulingEvaluationSubjectV1.md) | The subjects the check assessed. |
**period** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationPeriodV1**](SchedulingSchedulingEvaluationPeriodV1.md) | The scope of the check. Equal to &#x60;context.window&#x60; unless the check covers a different period. |
**status** | **string** | Whether the check completed. Treat an unknown value as incomplete. An open-ended string. Known values: &#x60;COMPLETED&#x60;. |
**reason** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationCoverageReasonV1**](SchedulingSchedulingEvaluationCoverageReasonV1.md) | Why the check did not complete. Omitted when it completed. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
