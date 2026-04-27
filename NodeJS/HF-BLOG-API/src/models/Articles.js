import mongoose from "mongoose";

const { Schema } = mongoose;

const articleSchema = new Schema(
  {
    title: { type: String, required: true, trim: true, minlength: 3 },
    content: { type: String, required: true, minlength: 10 },
    tags: { type: [String], default: [] },
    author: { type: Schema.Types.ObjectId, ref: "User", required: true },
    published: { type: Boolean, default: false }
  },
  { timestamps: true }
);

export const Article = mongoose.model("Article", articleSchema);