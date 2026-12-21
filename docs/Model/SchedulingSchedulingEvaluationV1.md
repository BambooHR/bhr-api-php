# # SchedulingSchedulingEvaluationV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**context** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationContextV1**](SchedulingSchedulingEvaluationContextV1.md) |  |
**evaluated_at** | **\DateTime** | UTC timestamp of when the evaluation was computed. It is not a freshness guarantee or a snapshot token. |
**findings** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationFindingV1[]**](SchedulingSchedulingEvaluationFindingV1.md) | The findings the caller may see. Array order has no meaning. |
**coverage** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationCoverageV1[]**](SchedulingSchedulingEvaluationCoverageV1.md) | Every check the evaluation recorded. |
**decision** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationDecisionV1**](SchedulingSchedulingEvaluationDecisionV1.md) | The action-policy outcome, or null when no action policy was applied. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
