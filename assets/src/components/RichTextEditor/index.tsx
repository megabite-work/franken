import React, { forwardRef } from "react";
import {
  useEditor,
  EditorContent,
  UseEditorOptions,
  EditorContext,
} from "@tiptap/react";
import { StarterKit } from "@tiptap/starter-kit";
import { Image } from "@tiptap/extension-image";
import { TextAlign } from "@tiptap/extension-text-align";
import { BulletList } from "@tiptap/extension-bullet-list";
import { OrderedList } from "@tiptap/extension-ordered-list";
import { ListItem } from "@tiptap/extension-list-item";
import {
  AlignCenterIcon,
  AlignLeftIcon,
  AlignRightIcon,
  BoldIcon,
  Heading1Icon,
  Heading2Icon,
  Heading3Icon,
  ItalicIcon,
  ListIcon,
  ListOrderedIcon,
  Paperclip,
  RedoIcon,
  UnderlineIcon,
  UndoIcon,
} from "lucide-react";
import { cn } from "@/lib/utils";
import {
  handleImageUpload,
  MAX_FILE_SIZE,
} from "../../apps/admin/utils/rich-editor";
import ImageUploadNode from "./image-upload-node/image-upload-node-extension";
import { ImageUploadButton } from "./image-upload-node/ImageUplaodButton";

type Props = UseEditorOptions & {
  value?: string;
  onChange?: (value: string) => void;
  classes?: {
    container?: string;
  };
};

const RichTextEditor = forwardRef<HTMLDivElement, Props>(
  ({ value, onChange, ...props }, ref) => {
    const editor = useEditor({
      immediatelyRender: false,
      extensions: [
        StarterKit.configure({
          bulletList: false,
          orderedList: false,
          listItem: false,
          heading: { levels: [1, 2, 3] },
        }),
        TextAlign.configure({
          types: ["heading", "paragraph"],
        }),
        BulletList,
        OrderedList,
        ListItem,
        Image,
        ImageUploadNode.configure({
          accept: "image/*",
          maxSize: MAX_FILE_SIZE,
          limit: 3,
          upload: handleImageUpload,
          onError: (error: any) => console.error("Upload failed:", error),
        }),
      ],
      content: value,
      onUpdate: ({ editor }) => {
        onChange?.(editor.getHTML());
      },
      ...props,
    });

    if (!editor) return null;

    const buttonStyle =
      "h-10 w-10 flex items-center justify-center cursor-pointer hover:bg-gray-50 link-transition last:border-r";

    return (
      <EditorContext.Provider value={{ editor }}>
        <div
          className={cn(
            "border rounded-md overflow-hidden",
            props.classes?.container
          )}
        >
          <div className="flex flex-wrap divide-x w-full border-b">
            <button
              type="button"
              onClick={() => editor.chain().focus().undo().run()}
              className={buttonStyle}
            >
              <UndoIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().redo().run()}
              className={buttonStyle}
            >
              <RedoIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().toggleBold().run()}
              className={buttonStyle}
            >
              <BoldIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().toggleItalic().run()}
              className={buttonStyle}
            >
              <ItalicIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().toggleUnderline().run()}
              className={buttonStyle}
            >
              <UnderlineIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().setParagraph().run()}
              className={buttonStyle}
            >
              P
            </button>
            <button
              type="button"
              onClick={() =>
                editor.chain().focus().toggleHeading({ level: 1 }).run()
              }
              className={buttonStyle}
            >
              <Heading1Icon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() =>
                editor.chain().focus().toggleHeading({ level: 2 }).run()
              }
              className={buttonStyle}
            >
              <Heading2Icon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() =>
                editor.chain().focus().toggleHeading({ level: 3 }).run()
              }
              className={buttonStyle}
            >
              <Heading3Icon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().toggleBulletList().run()}
              className={buttonStyle}
            >
              <ListIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().toggleOrderedList().run()}
              className={buttonStyle}
            >
              <ListOrderedIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().setTextAlign("left").run()}
              className={buttonStyle}
            >
              <AlignLeftIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() =>
                editor.chain().focus().setTextAlign("center").run()
              }
              className={buttonStyle}
            >
              <AlignCenterIcon className="size-4" />
            </button>
            <button
              type="button"
              onClick={() => editor.chain().focus().setTextAlign("right").run()}
              className={buttonStyle}
            >
              <AlignRightIcon className="size-4" />
            </button>
            <ImageUploadButton
              editor={editor}
              hideWhenUnavailable={true}
              showShortcut={false}
              onInserted={() => console.log("Image inserted!")}
              className={buttonStyle}
            >
              <Paperclip className="size-4" />
            </ImageUploadButton>
          </div>
          <EditorContent
            className="prose-custom prose"
            editor={editor}
            ref={ref}
          />
        </div>
      </EditorContext.Provider>
    );
  }
);

export default RichTextEditor;
