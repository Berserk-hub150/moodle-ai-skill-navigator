# Create a revision deck

Create 10–20 original cards about a single topic. [View the deck schema](flashcards/README.md) and [sample study session](flashcards/STUDY.md).

[Find an unassigned task](https://github.com/Berserk-hub150/moodle-ai-skill-navigator/issues?q=is%3Aissue+is%3Aopen+label%3Amicro-contribution+-label%3A%22in+review%22+no%3Aassignee) · [Review open PRs](https://github.com/Berserk-hub150/moodle-ai-skill-navigator/pulls) · [Contributors](https://github.com/Berserk-hub150/skillhawk/blob/main/community/DASHBOARD.md#contributors)

1. Comment `/claim` on an open task and wait for confirmation. An eyes reaction means the task is occupied or already submitted. Use `/release` to free your assignment.
2. Follow the issue link to create one new JSON file in a fork. Keep the path and fixed fields. Replace placeholders with original plain text. Never include personal data or credentials.
3. Put the bracketed task ID in the PR title and `Closes #123` in the description, replacing 123 with the correct issue number. Check for related PRs first.
4. The bot checks the file and issue link. A maintainer reviews accuracy. A star is appreciated if you find AI Skill Navigator helpful and is always optional.

The workflow checks inactive assignments after seven days. Reply to the reminder within seven more days to keep yours. Tasks with pending submissions are held for review.

## Maintainers

The [catalog](../.github/community/tasks.cjs) feeds the [issue queue](https://github.com/Berserk-hub150/moodle-ai-skill-navigator/actions/workflows/community-issue-factory.yml). It adds at most two new tasks per run, with a ceiling of eight open tasks and a separate limit of eight pending submissions. Existing tasks count toward those limits. A closed identifier stays retired. Check out the repository and run `node --test .github/community/test.cjs` to exercise the rules.

The guard reads proposed files as data from GitHub. It never runs code from a contributor's branch. For optional squash merge, approve the current revision as repository owner and add `community-auto-merge`. The twice-daily job requires a clean merge state, passing primary CI for the exact revision, an unambiguous linked task and a single new regular JSON file. Any competing submission or change request leaves the decision to you. You can also [run the merge check](https://github.com/Berserk-hub150/moodle-ai-skill-navigator/actions/workflows/community-fast-merge.yml) manually for a specific approved PR.

Use manual review for existing multi-file work, corrections to merged files, older submissions with closed tasks and any conflicting proposals. [Full contribution guide](../CONTRIBUTING.md).
