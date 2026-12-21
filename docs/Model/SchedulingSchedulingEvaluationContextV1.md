# # SchedulingSchedulingEvaluationContextV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**question** | **string** | The business question the server evaluated. An open-ended string. Known values: &#x60;EMPLOYEE_ASSIGNMENT&#x60;. |
**subjects** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationSubjectV1[]**](SchedulingSchedulingEvaluationSubjectV1.md) | The subjects the question is about. &#x60;EMPLOYEE_ASSIGNMENT&#x60; has one employee and the target shift. |
**state** | **string** | The state assessed. &#x60;PROPOSED&#x60; assesses a hypothetical assignment. An open-ended string. Known values: &#x60;PROPOSED&#x60;. |
**schedule_view** | **string** | The schedule data the evaluation reads. &#x60;PUBLISHED&#x60; uses published times and assignments and ignores draft and staged edits. An open-ended string. Known values: &#x60;PUBLISHED&#x60;. |
**window** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationPeriodV1**](SchedulingSchedulingEvaluationPeriodV1.md) | The reporting window. It does not bound all supporting data the evaluation read. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
