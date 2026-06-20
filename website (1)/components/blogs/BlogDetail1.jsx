"use client";

import React from "react";
import Comments from "./Comments";
import CommentForm from "./CommentForm";
import Image from "next/image";

export default function rBlogDetail1({ blog }) {
  return (
    <div className="blog-detail-wrap">
      {blog.featured_image && (
        <div className="image" style={{backgroundImage: `url(${blog.featured_image.urls.original})`, backgroundPosition: 'center', backgroundRepeat: 'no-repeat', backgroundSize: 'cover', height: '500px'}}>
          {/* <Image
            src={blog.featured_image.urls.medium}
            alt={blog.title}
            style={{ width: "100%", height: "433px" , objectFit: "cover" }}
            width={900}
            height={500}
          /> */}
        </div>
      )}
      <div className="inner">
        <div className="heading">
          <ul className="list-tags has-bg justify-content-center">
            {blog.categories?.map((cat) => (
              <li key={cat.id}>
                <a href="#" className="link">
                  {cat.name}
                </a>
              </li>
            ))}
          </ul>
          <h3 className="fw-5">{blog.title}</h3>
          <div className="meta justify-content-center">
            <div className="meta-item gap-8">
              <div className="icon">
                <i className="icon-calendar" />
              </div>
              <p className="body-text-1">
                {new Date(blog.published_at).toLocaleDateString()}
              </p>
            </div>
          </div>
        </div>

        <div
          className="content"
          dangerouslySetInnerHTML={{ __html: blog.content }}
        />

        {/* <Comments />
        <CommentForm /> */}
      </div>
    </div>
  );
}
