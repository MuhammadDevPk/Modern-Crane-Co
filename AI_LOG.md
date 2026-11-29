## Tools used: Antigravity for coding, Gemini for planning and logic

## Prompt 1:
Build the backend for a Parametric Single-Girder Top-Running Overhead (EOT) Crane Drawing Generator in this Laravel + SQLite project. Do NOT build Vue frontend pages yet—focus strictly on database, validation.

1. Database & Model
- Ensure SQLite is configured cleanly (`database/database.sqlite`).
- Create a migration and `CraneDesign` Eloquent model with columns:
  - `id`
  - `title` (string, 255)
  - `capacity_tonnes` (decimal 6,2)
  - `span_meters` (decimal 6,2)
  - `lifting_height_meters` (decimal 6,2)
  - `timestamps`

2. Server-Side Validation (Form Requests)
- Create a base/shared validation rule set for crane dimensions:
  - `capacity_tonnes`: required, numeric, min:1, max:15
  - `span_meters`: required, numeric, min:6, max:22
  - `lifting_height_meters`: required, numeric, min:3, max:12
- Add a custom cross-field validation check (`after()`):
  - If `capacity_tonnes > 10` AND `span_meters > 18`, fail validation with a 422 message: "Loads above 10 tonnes across spans over 18 m exceed typical single-girder limits. Please reduce span/capacity."
- Create `GenerateDrawingRequest` (`title` nullable|string|max:255) for live previewing, and `SaveCraneDesignRequest` (`title` required|string|max:255) for creating/updating saved designs.


## Prompt 2:
we have to keep UI/UX like img 1 so it is clear where to create design where to see all etc. right now it is looking very bad see img 2. Also we have 1 rule. no vue component code is more than 300 lines. if it increases more than 300 then create sub component and also create reuseable components instead of duplicating code in multiple files. also set this rul 300 line rule and reuseable components in harness .md

## Prompt 3:
Now review ur code as a staff vetern engineer find flaws, bugs, udefinied, useless, extra messy, buggy, bad, dead, orphan code
AI Response: ![alt text](image.png)


## Prompt 4:
And also please improve the button spacing, like move module buttons within the navbar header and create the net parameters buttons from module box to the top horizontal line in proper horizontal way so that we get a huge space on the screen. And then in row screen, we have to show all the cards in just one screen, like all three views and also the table in proper like we can decrease their sizes so that we can see show all of them, but we have to show them in the full screen with the table and all the stuff so that the the mechanic don't have to scroll down.

## One Time the AI Was Wrong and How I Caught It:
What went wrong: While planning CraneDrawingService, the AI gave me formulas for crane weight (0.28 × Span × √Capacity) and wheel load. It also labeled clearances taken from the sample drawing (235 mm side gap, 200 mm roof gap, and 620 mm hook gap) as fixed rules

How I caught it: I did not see any formulas written in the assignment PDF, so I questioned the AI and asked where those rules came from. When I pushed back, the AI checked its own work and admitted that it had invented the weight formula (which did not even match the 8.9 t crane printed on the sample sheet) and wrongly treated one sample drawing's clearances as fixed rules.

How I fixed it: We removed the invented weight and wheel-load formulas completely, kept CraneDrawingService focused only on 2D drawing geometry, and marked the sample-sheet clearances honestly as estimates